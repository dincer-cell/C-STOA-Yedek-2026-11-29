<?php

namespace App\Models\Concerns;

use App\Models\MediaItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

trait HasCover
{
    public function cover(): BelongsTo
    {
        return $this->belongsTo(MediaItem::class, 'cover_media_id');
    }

    /** @param array<int>|null $ids */
    public static function mediaList(?array $ids): Collection
    {
        if (! $ids) {
            return collect();
        }
        $items = MediaItem::whereIn('id', $ids)->where('usage_allowed', true)->get()->keyBy('id');

        return collect($ids)->map(fn ($id) => $items->get($id))->filter()->values();
    }
}
