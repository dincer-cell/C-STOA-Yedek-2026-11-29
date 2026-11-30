<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const DEFAULTS = [
        'company_name' => 'Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti.',
        'phone' => '+90 530 997 72 77',
        'whatsapp' => '',
        'email' => 'info@stoatravel.com',
        'quote_email' => 'info@stoatravel.com',
        'address' => "Sarıgüllük Mahallesi, Maraşel Fevzi Çakmak Bulvarı,\nSanko Park AVM No:23/2B02\n27060 Şehitkamil/Gaziantep",
        'maps_embed' => 'https://www.google.com/maps?q=Sanko+Park+AVM+Gaziantep&output=embed',
        'instagram' => 'https://www.instagram.com/stoahatay/',
        'facebook' => 'https://www.facebook.com/stoatravel',
        'tursab_no' => '12818',
        'tursab_url' => 'https://www.tursab.org.tr/tr/ddsv',
        'iata' => '1',
        'hero_title' => 'Kongre, organizasyon ve seyahatte güvenilir yerel ortağınız',
        'hero_text' => 'Hatay, Gaziantep, Adana ve Mersin’de toplantı ve kongrelerinizi planlıyor, misafirlerinizi karşılıyor, seyahatinizi baştan sona organize ediyoruz.',
        'hero_media_id' => '',
        'kvkk_text' => 'Formda paylaştığınız bilgiler yalnızca talebinize dönüş yapmak için kullanılır ve üçüncü kişilerle paylaşılmaz.',
        'gtm_id' => 'GTM-TRD9BG9',
        'ga_id' => 'G-LTSQ3CWR19',
        'default_meta_description' => 'STOA Travel & Organizasyon: Gaziantep merkezli A grubu seyahat acentesi ve IATA acente. Kongre organizasyonu, tur, otel, vize, uçak bileti ve transfer hizmetleri.',
    ];

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    public static function all_(): array
    {
        try {
            return self::cached();
        } catch (\Throwable) {
            return self::DEFAULTS; // kurulumdan önce tablo yokken
        }
    }

    private static function cached(): array
    {
        return Cache::rememberForever('site.settings', fn () => array_merge(
            self::DEFAULTS,
            self::query()->pluck('value', 'key')->filter(fn ($v) => $v !== null)->all()
        ));
    }

    public static function get_(string $key, $default = null)
    {
        return self::all_()[$key] ?? $default;
    }

    public static function put(array $values): void
    {
        foreach ($values as $k => $v) {
            self::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        Cache::forget('site.settings');
    }
}
