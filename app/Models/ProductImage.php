<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $table = 'product_images';

    public const UPDATED_AT = null;

    protected $fillable = ['product_id', 'image_path', 'alt_text', 'sort_order'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Returns a public URL only when the file really exists; otherwise the label art is drawn. */
    public static function urlFor(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        $relative = 'uploads/'.ltrim($path, '/');

        return is_file(public_path($relative)) ? asset($relative) : null;
    }

    public function url(): ?string
    {
        return self::urlFor($this->image_path);
    }
}
