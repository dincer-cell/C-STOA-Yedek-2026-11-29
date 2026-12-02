<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaItem extends Model
{
    protected $guarded = [];

    protected $casts = ['usage_allowed' => 'bool'];

    public function getUrlAttribute(): string
    {
        return self::urlFor($this->disk, $this->path);
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster_path ? self::urlFor($this->disk, $this->poster_path) : null;
    }

    public static function urlFor(string $disk, string $path): string
    {
        if ($disk === 's3') {
            // Mevcut stoa-resource deposu: herkese açık okuma, kimlik bilgisi gerekmez.
            $base = rtrim(config('site.legacy_media_base'), '/');

            return $base.'/'.collect(explode('/', $path))->map(fn ($p) => rawurlencode($p))->implode('/');
        }

        return Storage::disk($disk)->url($path);
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function getLabelAttribute(): string
    {
        return trim(($this->folder ? $this->folder.' · ' : '').($this->title ?: basename($this->path)));
    }
}
