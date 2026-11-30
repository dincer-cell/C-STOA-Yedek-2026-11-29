<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const TYPES = [
        'kongre' => 'Kongre / organizasyon',
        'tur' => 'Tur',
        'otel' => 'Otel',
        'ucus' => 'Uçak bileti',
        'transfer' => 'Grup transferi / şoförlü araç',
        'kiralama' => 'Şoförsüz araç kiralama',
        'vize' => 'Vize',
        'genel' => 'Genel',
    ];

    public const STATUSES = [
        'yeni' => 'Yeni',
        'arandi' => 'Arandı',
        'teklif' => 'Teklif verildi',
        'kapandi' => 'Kapandı',
    ];

    protected $guarded = [];

    protected $casts = ['details' => 'array', 'kvkk_consent' => 'bool'];
}
