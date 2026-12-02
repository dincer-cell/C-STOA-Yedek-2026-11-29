<?php

namespace App\Models;

use App\Models\Concerns\HasCover;
use App\Models\Concerns\HasEnglish;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasCover, HasEnglish;

    protected $guarded = [];

    protected $casts = ['content' => 'array', 'is_published' => 'bool'];
}
