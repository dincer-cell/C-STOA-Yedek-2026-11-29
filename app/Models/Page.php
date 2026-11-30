<?php

namespace App\Models;

use App\Models\Concerns\HasCover;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasCover;

    protected $guarded = [];

    protected $casts = ['content' => 'array', 'is_published' => 'bool'];
}
