<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class OurStory extends Model
{
    use StorageTrait;

    protected $table = 'our_story';

    protected $fillable = [
        'image',
        'title',
        'content',
        'button_text',
        'category_id',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'category_id' => 'integer',
    ];

    protected $appends = ['image_full_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageFullUrlAttribute(): string|null|array
    {
        $value = $this->image;
        if (isset($this->storage) && count($this->storage) > 0) {
            $storage = $this->storage->where('key', 'image')->first();
        }
        return $this->storageLink('our-story', $value, $storage['value'] ?? 'public');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saved(function ($model) {
            \Illuminate\Support\Facades\Cache::forget('cache_our_story_section');

            $file = 'image';
            $storage = config('filesystems.disks.default') ?? 'public';
            if ($model->isDirty($file)) {
                DB::table('storages')->updateOrInsert([
                    'data_type' => get_class($model),
                    'data_id'   => $model->id,
                    'key'       => $file,
                ], [
                    'value'      => $storage,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('cache_our_story_section');
        });
    }
}
