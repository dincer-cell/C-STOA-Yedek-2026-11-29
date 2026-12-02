<?php

namespace App\Models;

use App\Models\Concerns\HasEnglish;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Brand extends Model
{
    use HasEnglish;

    protected $guarded = [];

    protected $casts = ['is_visible' => 'bool'];

    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaItem::class, 'logo_media_id');
    }
}
