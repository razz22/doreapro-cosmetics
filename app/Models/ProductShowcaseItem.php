<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class ProductShowcaseItem extends Model
{
    use StorageTrait;

    protected $fillable = ['product_id', 'image', 'sort_order'];

    protected $casts = ['product_id' => 'integer', 'sort_order' => 'integer'];

    protected $appends = ['image_full_url'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getImageFullUrlAttribute(): string|null|array
    {
        $value = $this->image;
        $storage = null;
        if (isset($this->storage) && count($this->storage) > 0) {
            $storage = $this->storage->where('key', 'image')->first();
        }
        return $this->storageLink('product-showcase', $value, $storage['value'] ?? 'public');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saved(function ($model) {
            \Illuminate\Support\Facades\Cache::forget('cache_product_showcase_items');

            $storage = config('filesystems.disks.default') ?? 'public';
            if ($model->isDirty('image') && $model->image) {
                DB::table('storages')->updateOrInsert([
                    'data_type' => get_class($model),
                    'data_id'   => $model->id,
                    'key'       => 'image',
                ], [
                    'value'      => $storage,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('cache_product_showcase_items');
        });
    }
}
