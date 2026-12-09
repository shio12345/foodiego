<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'description', 'price', 'image_path', 'prep_time', 'is_available'])]
class MenuItem extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'prep_time' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function imageUrl(): string
    {
        if ($this->image_path) {
            return str_starts_with($this->image_path, 'http')
                ? $this->image_path
                : asset('storage/'.$this->image_path);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=f97316&color=fff&size=400';
    }
}
