<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = ['parent_id', 'name', 'slug', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /** Tone used by the product label art: one of savory, sweet, nut, fruit, plain. */
    public function tone(): string
    {
        $s = $this->slug.' '.mb_strtolower($this->name);

        return match (true) {
            str_contains($s, 'man') || str_contains($s, 'kho') || str_contains($s, 'mặn') => 'savory',
            str_contains($s, 'ngot') || str_contains($s, 'banh') || str_contains($s, 'kẹo') => 'sweet',
            str_contains($s, 'hat') || str_contains($s, 'hạt') => 'nut',
            str_contains($s, 'trai-cay') || str_contains($s, 'say') => 'fruit',
            default => 'plain',
        };
    }
}
