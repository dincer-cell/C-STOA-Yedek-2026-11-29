<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const DEFAULTS = [
        'company_name' => 'Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti.',
        'phone' => '+90 530 997 72 77',
        'email' => 'info@stoatravel.com',
        'address' => "Sarıgüllük Mahallesi,\nMaraşel Fevzi Çakmak Bulvarı,\nSanko Park AVM No:23/2B02\n27060 Şehitkamil/Gaziantep",
        'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1502.5243464942637!2d37.36293566705918!3d37.063729114563856!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1531e13fcaae3333%3A0xaea378c98547280!2sSankoPark%20AVM!5e0!3m2!1str!2sus!4v1725998772276!5m2!1str!2sus',
        'instagram' => 'https://www.instagram.com/stoahatay/',
        'facebook' => 'https://www.facebook.com/stoatravel',
        'tursab_url' => 'https://www.tursab.org.tr/tr/ddsv',
        'hero_title' => "stoa\ntravel &\norganizasyon",
        'hero_text' => "Stoa Travel Ve Organizasyon Hizmetleri Ltd. Şti. Gaziantep İlinde A Grubu Seyahat Acentesi ve IATA Acente Olarak Faaliyet Göstermektedir.\n\nYurtdışı Turlar, Vize Hizmetleri, Yurtiçi Oteller, Tatil Otelleri, Yurtdışı Otelleri, Cruise Turları, Nehir Turları, Uçak Biletleri, Gaziantep Kalkış Kültür Turları Hizmetleriyle Sizleri Bekliyor...",
        'hero_video_1' => '',
        'hero_video_2' => '',
        'hero_video_3' => '',
        'footer_text' => 'Stoa, Antik Yunanistan mimarisinde bir sokak ya da agoranın yanında yer alan, üstü kapalı, sütunlu galerilerdir.',
        'copyright' => '© {yil} STOA Team | Tüm hakları saklıdır.',
        'gtm_id' => 'GTM-TRD9BG9',
        'ga_id' => 'G-LTSQ3CWR19',
        'default_meta_description' => 'Stoa Travel Ve Organizasyon Hizmetleri Ltd. Şti. Gaziantep İlinde A Grubu Seyahat Acentesi ve IATA Acente Olarak Faaliyet Göstermektedir. Yurtdışı Turlar, Vize Hizmetleri, Oteller, Uçak Biletleri ve Kültür Turları.',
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
