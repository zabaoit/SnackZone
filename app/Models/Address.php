<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = ['user_id', 'receiver_name', 'receiver_phone', 'address_line', 'ward', 'district', 'province', 'is_default'];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fullLine(): string
    {
        return implode(', ', array_filter([$this->address_line, $this->ward, $this->district, $this->province]));
    }
}
