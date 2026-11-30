<?php

namespace App\Models;

use App\Models\Concerns\HasCover;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasCover;

    protected $guarded = [];

    protected $casts = ['sections' => 'array', 'is_published' => 'bool', 'video_start' => 'float'];

    public function video(): BelongsTo
    {
        return $this->belongsTo(MediaItem::class, 'video_media_id');
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort');
    }
}
