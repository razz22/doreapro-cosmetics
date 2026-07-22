<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class InstagramGalleryItem extends Model
{
    use StorageTrait;

    protected $fillable = ['image', 'instagram_url', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    protected $appends = ['image_full_url'];

    public function getImageFullUrlAttribute(): string|null|array
    {
        $value = $this->image;
        $storage = null;
        if (isset($this->storage) && count($this->storage) > 0) {
            $storage = $this->storage->where('key', 'image')->first();
        }
        return $this->storageLink('instagram-gallery', $value, $storage['value'] ?? 'public');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saved(function ($model) {
            \Illuminate\Support\Facades\Cache::forget('cache_instagram_gallery_items');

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
            \Illuminate\Support\Facades\Cache::forget('cache_instagram_gallery_items');
        });
    }
}
