<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\MediaItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Eski statik siteden (29.11.2026 yedeği) içerik ve medya kayıtlarını aktarır.
 * Dosyalar kopyalanmaz: mevcut S3 adresleri korunur. Tekrar çalıştırılabilir.
 */
class LegacyContentSeeder extends Seeder
{
    private const FOLDERS = [
        'op-hazirlik' => 'Kongre / Operasyon hazırlık',
        'personel' => 'Kongre / Personel',
        'projeksiyon' => 'Kongre / Projeksiyon ve ışık',
        'susleme' => 'Kongre / Süsleme ve dekorasyon',
        'sahne' => 'Kongre / Sahne',
    ];


    public function run(): void
    {
        $this->importMedia();
        $this->importServices();
        $this->importPagesAndBrands();
        $this->importRedirects();

        // Ana sayfa açılışındaki üç video (eski sitedekiyle aynı).
        if (! Setting::whereIn('key', ['hero_video_1', 'hero_video_2', 'hero_video_3'])->exists()) {
            Setting::put([
                'hero_video_1' => (string) $this->media('videos/stoa.mp4'),
                'hero_video_2' => (string) $this->media('videos/tr.mp4'),
                'hero_video_3' => (string) $this->media('videos/kongre-hizmetleri.mp4'),
            ]);
        }
    }

    private function importMedia(): void
    {
        $rows = array_map('str_getcsv', file(database_path('seeders/data/legacy-media.csv'), FILE_IGNORE_NEW_LINES));
        array_shift($rows);
        foreach ($rows as [$path, $type, $kb, $pages, $url]) {
            if ($type === 'favicon') {
                continue;
            }
            $disk = str_starts_with($url, 'https://stoa-resource') ? 's3' : 'public';
            if ($disk === 'public') {
                continue; // eski sunucudaki tek PDF: bağlantısız, arşivde
            }
            $folder = match (true) {
                $type === 'video' => 'Videolar',
                str_contains($path, 'kongre-hizmetleri/') => self::FOLDERS[explode('/', $path)[3]] ?? 'Kongre',
                default => 'Logolar ve marka',
            };
            MediaItem::updateOrCreate(['disk' => $disk, 'path' => $path], [
                'type' => $type === 'video' ? 'video' : 'image',
                'title' => Str::headline(pathinfo($path, PATHINFO_FILENAME)),
                'folder' => $folder,
                'alt' => $type === 'galeri' ? 'STOA kongre organizasyonu – '.Str::after($folder, '/ ') : null,
                'size_kb' => (int) $kb,
                'legacy_url' => $url,
            ]);
        }
    }

    private function media(string $path): ?int
    {
        return MediaItem::where('path', $path)->value('id');
    }

    private function importServices(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/legacy-services.json')), true);
        // Eski ana sayfadaki sıra, kart başlıkları, çizgi renkleri ve video başlangıç saniyeleri.
        $meta = [
            'kongre-hizmetleri' => ["kongre\nhizmetleri", '#872828', 'videos/kongre-hizmetleri.mp4', null],
            'rehber-ve-tur-hizmetleri' => ["rehber ve\ntur hizmetleri", '#E7C95F', 'videos/tur-hizmetleri.mp4', 4.4],
            'otel-hizmetleri' => ["otel\nhizmetleri", '#5678D0', 'videos/otel-hizmetleri.mp4', 1.0],
            'vize-hizmetleri' => ["vize\nhizmetleri", '#FF9E45', 'videos/vize-hizmetleri.mp4', null],
            'ucak-bileti-hizmetleri' => ["uçak bileti\nhizmetleri", '#E75F5F', 'videos/ucak.mp4', 5.0],
            'transfer-hizmetleri' => ["transfer\nhizmetleri", '#80BE43', 'videos/transfer-hizmetleri.mp4', null],
        ];
        $sort = 0;
        foreach ($meta as $slug => [$cardTitle, $color, $video, $start]) {
            $page = $data[$slug];
            $sections = [];
            foreach ($page['sections'] as $i => $s) {
                $title = $s['title'];
                if ($slug === 'transfer-hizmetleri' && $i === 3) {
                    $title = 'Hatay Binek Tahsis ve Transfer Hizmetleri'; // eski sitede başlık yanlış kopyalanmıştı
                }
                $sections[] = [
                    'title' => $title,
                    'body' => $s['body'],
                    'media_ids' => array_values(array_unique(array_filter(array_map(fn ($p) => $this->media($p), $s['images'])))),
                ];
            }
            Service::updateOrCreate(['slug' => $slug], [
                'title' => $page['title'],
                'subtitle' => $page['subtitle'],
                'card_title' => $cardTitle,
                'color' => $color,
                'sections' => $sections,
                'video_media_id' => $this->media($video),
                'video_start' => $start,
                'meta_title' => $page['title'].' | STOA Travel & Organizasyon',
                'sort' => $sort += 10,
                'is_published' => true,
            ]);
        }
    }

    private function importPagesAndBrands(): void
    {
        Page::updateOrCreate(['slug' => 'hakkimizda'], [
            'title' => 'Hakkımızda',
            'subtitle' => 'Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti.',
            'content' => [
                ['type' => 'text', 'data' => ['body' => '<p>Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti., Gaziantep’te A Grubu seyahat acentesi (TÜRSAB belge no 12818) ve IATA acente olarak faaliyet gösterir.</p><p>Hatay, Gaziantep, Adana ve Mersin bölgesinde kongre ve toplantı organizasyonu, grup transferi, yurtiçi ve yurtdışı tur, otel, vize ve uçak bileti hizmetleri sunar.</p><p>Stoa, Antik Yunan mimarisinde agoranın yanında yer alan, üstü kapalı, sütunlu galeridir.</p>']],
            ],
            'meta_description' => 'STOA Travel & Organizasyon hakkında: Gaziantep merkezli A grubu seyahat acentesi ve IATA acente.',
        ]);
        Page::updateOrCreate(['slug' => 'grup-sirketleri'], [
            'title' => 'Grup Şirketlerimiz',
            'subtitle' => 'Online hizmetlerimiz',
            'content' => [],
            'meta_description' => 'STOA Travel markaları: Turunual, Otelinial, Hatay Vize, VisitHTY ve şehir transfer siteleri.',
        ]);
        Page::updateOrCreate(['slug' => 'iletisim'], [
            'title' => 'İletişim',
            'subtitle' => 'Teklif ve bilgi için bize ulaşın',
            'content' => [],
            'meta_description' => 'STOA Travel & Organizasyon iletişim: Sanko Park AVM, Şehitkamil/Gaziantep. Telefon +90 530 997 72 77, info@stoatravel.com.',
        ]);

        // Eski sitedeki "Online Hizmetlerimiz" kartları (renkler eski tasarımdan) ve GoTransferTR.
        $brands = [
            ['turunual.com', 'https://turunual.com', 'Yurtiçi ve Yurtdışı Turlar', 'images/turunual.svg', '#FD8253', true],
            ['otelinial.com', 'https://otelinial.com', 'Yurtiçi ve Yurtdışı Oteller', 'images/otelinial logo.svg', '#31B29C', true],
            ['hatayvize.com', 'https://hatayvize.com', 'Vize İşlemleri', 'images/hatayvize.webp', '#C11A1A', true],
            ['visithty.com', 'https://visithty.com', 'Transfer', 'images/visithty.webp', '#48C2C8', true],
            ['gotransfertr.com', 'https://gotransfertr.com', 'Havalimanı Transferi', null, '#872828', true],
        ];
        foreach ($brands as $i => [$name, $url, $desc, $logo, $color, $visible]) {
            Brand::updateOrCreate(['name' => $name], [
                'url' => $url, 'description' => $desc, 'color' => $color, 'logo_media_id' => $logo ? $this->media($logo) : null,
                'sort' => ($i + 1) * 10, 'is_visible' => $visible,
            ]);
        }
    }

    private function importRedirects(): void
    {
        $map = ['/index' => '/', '/index.html' => '/'];
        foreach (['hakkimizda', 'grup-sirketleri', 'iletisim', 'kongre-hizmetleri', 'rehber-ve-tur-hizmetleri', 'otel-hizmetleri', 'vize-hizmetleri', 'ucak-bileti-hizmetleri', 'transfer-hizmetleri'] as $slug) {
            $map["/$slug.html"] = "/$slug";
        }
        foreach ($map as $from => $to) {
            Redirect::updateOrCreate(['from_path' => $from], ['to_path' => $to, 'status_code' => 301]);
        }
    }
}
