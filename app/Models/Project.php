<?php

namespace App\Models;

use App\Models\Concerns\HasCover;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasCover;

    protected $guarded = [];

    protected $casts = [
        'gallery' => 'array', 'permission_granted' => 'bool',
        'attendees_verified' => 'bool', 'is_published' => 'bool',
    ];

    /** Yalnız kullanım izni teyitli ve yayında olan projeler sitede görünür. */
    public function scopeVisible($q)
    {
        return $q->where('is_published', true)->where('permission_granted', true)->orderBy('sort');
    }
}
