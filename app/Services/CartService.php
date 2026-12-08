<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Guests keep their cart in the session; members keep it in the carts table.
 * The session cart is merged into the member cart on login.
 */
class CartService
{
    private const SESSION_KEY = 'cart';

    private ?Collection $cache = null;

    private function user(): ?User
    {
        return auth()->user();
    }

    private function dbCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    /** @return array<int,int> variant_id => quantity */
    private function raw(): array
    {
        if ($user = $this->user()) {
            return $this->dbCart($user)->items()->pluck('quantity', 'variant_id')->map(fn ($q) => (int) $q)->all();
        }

        return session(self::SESSION_KEY, []);
    }

    public function lines(): Collection
    {
        if ($this->cache) {
            return $this->cache;
        }
        $raw = $this->raw();
        $variants = ProductVariant::with(['product.coverImage', 'product.category'])
            ->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return $this->cache = collect($raw)->map(function ($qty, $variantId) use ($variants) {
            $variant = $variants->get($variantId);
            if (! $variant) {
                return null;
            }
            $available = $variant->is_active && $variant->product?->is_active ? $variant->stock_quantity : 0;

            return (object) [
                'variant' => $variant,
                'product' => $variant->product,
                'quantity' => $qty,
                'available' => $available,
                'problem' => $available === 0 ? 'Đã hết hàng' : ($qty > $available ? "Chỉ còn {$available} sản phẩm" : null),
                'line_total' => $variant->price * $qty,
            ];
        })->filter()->values();
    }

    public function count(): int
    {
        return (int) $this->lines()->sum('quantity');
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('line_total');
    }

    public function hasProblems(): bool
    {
        return $this->lines()->contains(fn ($l) => $l->problem !== null);
    }

    public function quantityOf(int $variantId): int
    {
        return (int) ($this->raw()[$variantId] ?? 0);
    }

    public function set(int $variantId, int $qty): void
    {
        $this->cache = null;
        if ($user = $this->user()) {
            $cart = $this->dbCart($user);
            if ($qty <= 0) {
                $cart->items()->where('variant_id', $variantId)->delete();
            } else {
                $cart->items()->updateOrCreate(['variant_id' => $variantId], ['quantity' => $qty]);
            }

            return;
        }
        $raw = session(self::SESSION_KEY, []);
        if ($qty <= 0) {
            unset($raw[$variantId]);
        } else {
            $raw[$variantId] = $qty;
        }
        session([self::SESSION_KEY => $raw]);
    }

    public function add(int $variantId, int $qty): void
    {
        $this->set($variantId, $this->quantityOf($variantId) + $qty);
    }

    public function clear(): void
    {
        $this->cache = null;
        if ($user = $this->user()) {
            $this->dbCart($user)->items()->delete();
        }
        session()->forget(self::SESSION_KEY);
    }

    public function mergeSessionInto(User $user): void
    {
        $guest = session(self::SESSION_KEY, []);
        if (! $guest) {
            return;
        }
        $cart = $this->dbCart($user);
        $stock = ProductVariant::whereIn('id', array_keys($guest))->pluck('stock_quantity', 'id');
        foreach ($guest as $variantId => $qty) {
            if (! $stock->has($variantId)) {
                continue;
            }
            $existing = (int) $cart->items()->where('variant_id', $variantId)->value('quantity');
            $cart->items()->updateOrCreate(
                ['variant_id' => $variantId],
                ['quantity' => max(1, min($existing + $qty, max(1, (int) $stock[$variantId])))]
            );
        }
        session()->forget(self::SESSION_KEY);
        $this->cache = null;
    }
}
