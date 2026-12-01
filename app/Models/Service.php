<?php

namespace App\Models;

use App\Models\Concerns\HasCover;
use App\Models\Concerns\HasEnglish;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasCover, HasEnglish;

    protected $guarded = [];

    protected $casts = ['sections' => 'array', 'is_published' => 'bool', 'video_start' => 'float'];

    public function video(): BelongsTo
    {
        return $this->belongsTo(MediaItem::class, 'video_media_id');
    }

    /** Geçerli dildeki bölümler: İngilizcede başlık ve metin "en.sections" içinden, görseller Türkçe bölümden. */
    public function localizedSections(): array
    {
        $sections = $this->sections ?? [];
        if (app()->getLocale() !== 'en') {
            return $sections;
        }
        $en = data_get($this->en, 'sections', []);

        return collect($sections)->map(fn ($s, $i) => array_merge($s, array_filter([
            'title' => $en[$i]['title'] ?? null,
            'body' => $en[$i]['body'] ?? null,
        ], fn ($v) => filled($v))))->all();
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort');
    }
}
