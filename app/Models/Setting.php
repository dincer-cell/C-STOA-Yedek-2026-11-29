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
        'hero_text' => "Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti., Gaziantep’te A Grubu seyahat acentesi ve IATA acentesi olarak faaliyet göstermektedir.\n\nYurt dışı turlar, vize hizmetleri, yurt içi ve yurt dışı oteller, tatil otelleri, cruise ve nehir turları, uçak biletleri ve Gaziantep kalkışlı kültür turlarıyla sizleri bekliyoruz.",
        'hero_video_1' => '',
        'hero_video_2' => '',
        'hero_video_3' => '',
        'footer_text' => 'Stoa, Antik Yunanistan mimarisinde bir sokak ya da agoranın yanında yer alan, üstü kapalı, sütunlu galerilerdir.',
        'copyright' => '© {yil} STOA Team | Tüm hakları saklıdır.',
        'gtm_id' => 'GTM-TRD9BG9',
        'ga_id' => 'G-LTSQ3CWR19',
        'default_meta_description' => 'Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti., Gaziantep’te A Grubu seyahat acentesi ve IATA acentesi olarak faaliyet göstermektedir. Yurt dışı turlar, vize hizmetleri, oteller, uçak biletleri ve kültür turları.',
        // İngilizce sürüm (boş bırakılırsa Türkçesi gösterilir)
        'hero_title_en' => "stoa\ntravel &\norganization",
        'hero_text_en' => "Stoa Travel & Organization is an A-Group travel agency (TÜRSAB licence 12818) and IATA agent based in Gaziantep, Türkiye.\n\nCongress and event organisation, guided and cultural tours, hotel bookings, visa services, flight tickets and transfers across Hatay, Gaziantep, Adana and Mersin.",
        'footer_text_en' => 'A stoa is a covered, colonnaded walkway that stood beside the agora in ancient Greek architecture.',
        'copyright_en' => '© {yil} STOA Team | All rights reserved.',
        'default_meta_description_en' => 'Stoa Travel & Organization: A-Group travel agency and IATA agent in Gaziantep, Türkiye. Congress organisation, tours, hotels, visas, flights and transfers.',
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

    /** Geçerli dile göre ayar: İngilizcede önce "_en" anahtarına bakar. */
    public static function t(string $key): ?string
    {
        $all = self::all_();
        if (app()->getLocale() === 'en' && filled($all[$key.'_en'] ?? null)) {
            return $all[$key.'_en'];
        }

        return $all[$key] ?? null;
    }

    public static function put(array $values): void
    {
        foreach ($values as $k => $v) {
            self::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        Cache::forget('site.settings');
    }
}
