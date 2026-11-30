<?php

namespace App\Models;

use App\Models\Concerns\HasCover;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasCover;

    protected $guarded = [];

    protected $casts = [
        'program' => 'array', 'gallery' => 'array',
        'is_published' => 'bool', 'is_featured' => 'bool', 'price' => 'decimal:2',
    ];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort');
    }
}
