<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Số di động Việt Nam: đúng 10 chữ số, đầu số 03, 05, 07, 08, 09. */
    public const PHONE_REGEX = '/^0[35789][0-9]{8}$/';

    public const PHONE_MESSAGE = 'Số điện thoại cần đúng 10 chữ số, bắt đầu bằng 03, 05, 07, 08 hoặc 09.';

    /** Bỏ dấu cách, dấu chấm, gạch nối và đổi +84 / 84 ở đầu thành 0. */
    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }
        $phone = preg_replace('/[\s.\-()]/', '', $phone);
        if (str_starts_with($phone, '+84')) {
            $phone = '0'.substr($phone, 3);
        } elseif (str_starts_with($phone, '84') && strlen($phone) === 11) {
            $phone = '0'.substr($phone, 2);
        }

        return $phone;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    /** First letter of the last word of a Vietnamese name, used for the avatar chip. */
    public function initial(): string
    {
        $parts = preg_split('/\s+/u', trim($this->full_name));

        return mb_strtoupper(mb_substr(end($parts) ?: $this->email, 0, 1));
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }
}
