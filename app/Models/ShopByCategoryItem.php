<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class ShopByCategoryItem extends Model
{
    use StorageTrait;

    protected $fillable = ['category_id', 'image', 'sort_order'];

    protected $casts = ['category_id' => 'integer', 'sort_order' => 'integer'];

    protected $appends = ['image_full_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageFullUrlAttribute(): string|null|array
    {
        $value = $this->image;
        $storage = null;
        if (isset($this->storage) && count($this->storage) > 0) {
            $storage = $this->storage->where('key', 'image')->first();
        }
        return $this->storageLink('shop-by-category', $value, $storage['value'] ?? 'public');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saved(function ($model) {
            \Illuminate\Support\Facades\Cache::forget('cache_shop_by_category_items');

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
            \Illuminate\Support\Facades\Cache::forget('cache_shop_by_category_items');
        });
    }
}
