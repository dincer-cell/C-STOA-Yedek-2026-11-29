<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'bool'];

    public static function normalize(string $path): string
    {
        return '/'.trim(strtolower(rawurldecode(parse_url($path, PHP_URL_PATH) ?? '')), '/');
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $r) {
            $r->from_path = self::normalize($r->from_path);
        });
    }
}
