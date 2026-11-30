<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\MediaItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Service;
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

    /** Rapordaki öneri: 16 kongre başlığı dört grupta. */
    private const KONGRE_GROUPS = [
        'Planlama ve kayıt' => ['Operasyon', 'Personel'],
        'Teknik prodüksiyon' => ['Ses', 'Projeksiyon', 'Işık', 'Bilgisayar', 'Teknik'],
        'Saha ve karşılama' => ['Stand', 'Baskı', 'Rehberlik', 'Restaurant'],
        'Tasarım ve yan etkinlikler' => ['Süsleme', 'Sahne', 'Konser', 'Hediye', 'Workshop'],
    ];

    private static function kongreGroup(string $title): string
    {
        foreach (self::KONGRE_GROUPS as $group => $words) {
            foreach ($words as $w) {
                if (str_contains($title, $w)) {
                    return $group;
                }
            }
        }

        return 'Tasarım ve yan etkinlikler';
    }

    public function run(): void
    {
        $this->importMedia();
        $this->importServices();
        $this->importPagesAndBrands();
        $this->importRedirects();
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
        $meta = [
            'kongre-hizmetleri' => ['kongre', 'kongre', 'videos/kongre-hizmetleri.mp4', 'Hatay, Gaziantep, Adana ve Mersin’de kongre ve toplantı organizasyonu: planlama, personel, teknik ekipman, sahne, dekorasyon, karşılama ve yan etkinlikler.'],
            'rehber-ve-tur-hizmetleri' => ['seyahat', 'tur', 'videos/tur-hizmetleri.mp4', 'Yurtiçi kültür turları, yurtdışı turlar, bölgesel ve kişiye özel turlar, rehberlik ve seyahat sigortası.'],
            'otel-hizmetleri' => ['seyahat', 'otel', 'videos/otel-hizmetleri.mp4', 'Yurtiçi tatil ve şehir otelleri, yurtdışı otel, balayı ve Kıbrıs otel rezervasyonu.'],
            'ucak-bileti-hizmetleri' => ['seyahat', 'ucus', 'videos/ucak.mp4', 'IATA acente STOA Travel ile yurtiçi ve yurtdışı uçak bileti.'],
            'vize-hizmetleri' => ['seyahat', 'vize', 'videos/vize-hizmetleri.mp4', 'Ticari, turistik, aile ziyareti ve öğrenci vizesi başvuru desteği.'],
            'transfer-hizmetleri' => ['transfer', 'transfer', 'videos/transfer-hizmetleri.mp4', 'D2 belgeli otobüs, midibüs, VIP ve binek araçlarla grup transferi ve araç tahsisi.'],
        ];
        $sort = 0;
        foreach ($meta as $slug => [$group, $quote, $video, $excerpt]) {
            $page = $data[$slug];
            $sections = [];
            foreach ($page['sections'] as $i => $s) {
                $title = $s['title'];
                if ($slug === 'transfer-hizmetleri' && $i === 3) {
                    $title = 'Hatay Binek Tahsis ve Transfer Hizmetleri'; // eski sitede başlık yanlış kopyalanmıştı
                }
                $sections[] = [
                    'group' => $slug === 'kongre-hizmetleri' ? self::kongreGroup($title) : null,
                    'title' => $title,
                    'body' => $s['body'],
                    'media_ids' => array_values(array_unique(array_filter(array_map(fn ($p) => $this->media($p), $s['images'])))),
                ];
            }
            if ($slug === 'kongre-hizmetleri') {
                $order = array_flip(array_keys(self::KONGRE_GROUPS));
                usort($sections, fn ($a, $b) => $order[$a['group']] <=> $order[$b['group']]);
            }
            $firstImage = collect($sections)->pluck('media_ids')->flatten()->first();
            Service::updateOrCreate(['slug' => $slug], [
                'title' => $page['title'],
                'subtitle' => $page['subtitle'],
                'menu_group' => $group,
                'excerpt' => $excerpt,
                'sections' => $sections,
                'video_media_id' => $this->media($video),
                'cover_media_id' => $firstImage,
                'quote_type' => $quote,
                'meta_title' => $page['title'].' | STOA Travel & Organizasyon',
                'meta_description' => $excerpt,
                'sort' => $sort += 10,
                'is_published' => true,
            ]);
        }

        Service::updateOrCreate(['slug' => 'arac-kiralama'], [
            'title' => 'Araç Kiralama',
            'subtitle' => 'Şoförsüz araç kiralama',
            'menu_group' => 'transfer',
            'excerpt' => 'Şoförsüz araç kiralama talepleriniz için bize ulaşın. Şoförlü araç ve grup taşımacılığı için Transfer Hizmetleri sayfasına bakın.',
            'sections' => [['title' => 'Şoförsüz Araç Kiralama', 'body' => '<p>İçerik panelden girilecek: araç sınıfları, teslim noktaları ve koşullar.</p>', 'media_ids' => []]],
            'quote_type' => 'kiralama',
            'sort' => 70,
            'is_published' => false,
        ]);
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
            'title' => 'Markalarımız',
            'subtitle' => 'STOA çatısı altındaki online hizmetler',
            'content' => [],
            'meta_description' => 'STOA Travel markaları: Turunual, Otelinial, Hatay Vize, VisitHTY ve şehir transfer siteleri.',
        ]);
        Page::updateOrCreate(['slug' => 'iletisim'], [
            'title' => 'İletişim',
            'subtitle' => 'Teklif ve bilgi için bize ulaşın',
            'content' => [],
            'meta_description' => 'STOA Travel & Organizasyon iletişim: Sanko Park AVM, Şehitkamil/Gaziantep. Telefon +90 530 997 72 77, info@stoatravel.com.',
        ]);

        // Rapor: 503 veren markalar doğrulanana kadar gizli.
        $brands = [
            ['Turunual', 'https://turunual.com/', 'Yurtiçi ve yurtdışı turlar', 'images/turunual.svg', false],
            ['Otelinial', 'https://otelinial.com/', 'Yurtiçi ve yurtdışı oteller', 'images/otelinial logo.svg', false],
            ['Hatay Vize', 'https://hatayvize.com/', 'Vize işlemleri', 'images/hatayvize.webp', false],
            ['VisitHTY', 'https://visithty.com/', 'Hatay transfer', 'images/visithty.webp', true],
            ['GoTransferTR', 'https://gotransfertr.com/', 'Havalimanı transferi', null, true],
        ];
        foreach ($brands as $i => [$name, $url, $desc, $logo, $visible]) {
            Brand::updateOrCreate(['name' => $name], [
                'url' => $url, 'description' => $desc, 'logo_media_id' => $logo ? $this->media($logo) : null,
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
