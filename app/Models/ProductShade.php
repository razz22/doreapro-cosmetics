<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductShade extends Model
{
    use StorageTrait;

    protected $fillable = [
        'product_id',
        'name',
        'color_code',
        'image',
        'storage',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getImageFullUrlAttribute(): string
    {
        $storageResult = $this->storageLink('product/shades', $this->image, $this->storage ?? 'public');
        return getStorageImages(path: $storageResult, type: 'backend-product');
    }
}
