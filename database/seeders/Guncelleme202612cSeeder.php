<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * 6 Aralık 2026 metin güncellemesi: dört grup şirketine göre metinler, Stoa Rent a Car ve Stoa Privé bölümleri,
 * kaldırılan hatayvize.com atıfları ve küçük düzeltmeler. Tekrar çalıştırılabilir; yalnızca eşleşen eski metni değiştirir.
 */
class Guncelleme202612cSeeder extends Seeder
{
    public function run(): void
    {
        $a = fn (string $url, string $text) => '<a href="'.$url.'" target="_blank" rel="noopener">'.$text.'</a>';
        $p = fn (string ...$parts) => '<p>'.implode('</p><p>', $parts).'</p>';
        $rent = $a('https://stoarentacar.com', 'stoarentacar.com');
        $prive = $a('https://stoaprive.com', 'stoaprive.com');

        $tr = [
            'Grup şirketlerimiz SDS Cyprus ile fuar ve kongre standlarını, GoTransfer TR ile havalimanı transferlerini de tek elden yönetiyoruz.' => 'Grup şirketlerimizle fuar ve kongre standlarını (SDS Cyprus), havalimanı transferlerini (GoTransfer TR), araç kiralamayı (Stoa Rent a Car) ve lüks özel turları (Stoa Privé) da tek elden sunuyoruz.',
            '<p>Ayrıca <a href="https://hatayvize.com" target="_blank" rel="noopener">hatayvize.com</a> adresinden online olarak detaylı bilgi alabilirsiniz.</p>' => '',
            "Hatay'da faaliyet gösteren ticari" => 'Hatay ve Gaziantep’te faaliyet gösteren ticari',
            "Hatay'da yaşayan misafirlerimizin" => 'Hatay ve Gaziantep’te yaşayan misafirlerimizin',
            'lütfen Stoa Vize Departmanı ile bağlantı kurun.' => 'lütfen vize departmanımızla iletişime geçin.',
        ];
        $en = [
            'Through our group companies we also deliver exhibition and congress stands (SDS Cyprus) and airport transfers (GoTransfer TR).' => 'Through our group companies we also offer exhibition and congress stands (SDS Cyprus), airport transfers (GoTransfer TR), car rental (Stoa Rent a Car) and luxury private journeys (Stoa Privé).',
            '<p>More information online: <a href="https://hatayvize.com" target="_blank" rel="noopener">hatayvize.com</a></p>' => '',
            'For business owners and employees in Hatay travelling' => 'For business owners and employees in Hatay and Gaziantep travelling',
        ];
        $fix = function ($value, array $map) use (&$fix) {
            if (is_array($value)) {
                return array_map(fn ($v) => $fix($v, $map), $value);
            }

            return is_string($value) ? str_replace(array_keys($map), array_values($map), $value) : $value;
        };

        // [slug => [[sonrasına eklenecek TR başlık | null = sona, TR başlık, TR metin, EN başlık, EN metin]]]
        $newSections = [
            'transfer-hizmetleri' => [[null,
                'Araç Kiralama (Stoa Rent a Car)', $p(
                    'Aracı kendiniz kullanmak isterseniz grup şirketimiz Stoa Rent a Car ile Gaziantep, Hatay ve Adana’da araç kiralayabilirsiniz. Gaziantep, Hatay ve Adana Çukurova havalimanlarında terminal çıkışında, ayrıca Gaziantep ve Adana şehir merkezlerinde, Antakya ve İskenderun’da teslim yapılır.',
                    'Araçlar kaskolu ve bakımlıdır, gizli ücret yoktur. 7/24 yol yardımı verilir; alış saatinden 48 saat öncesine kadar ücretsiz iptal edebilirsiniz.',
                    'Araçları ve fiyatları görmek, online rezervasyon yapmak için: '.$rent),
                'Car Rental (Stoa Rent a Car)', $p(
                    'If you prefer to drive yourself, our group company Stoa Rent a Car offers car rental in Gaziantep, Hatay and Adana, with delivery at the terminal exit of Gaziantep, Hatay and Adana Çukurova airports and in Gaziantep and Adana city centres, Antakya and İskenderun.',
                    'Insured, well-maintained cars with no hidden fees, 24/7 roadside assistance and free cancellation up to 48 hours before pick-up.',
                    'See the fleet and prices and book online at '.$rent.'.'),
            ]],
            'rehber-ve-tur-hizmetleri' => [['Butik ve Kişiye Özel Turlar',
                'Lüks Özel Turlar (Stoa Privé)', $p(
                    'Grup şirketimiz Stoa Privé, İstanbul çıkışlı ve en fazla 20 misafirlik küçük gruplarla dünyanın ve Türkiye’nin özel köşelerine lüks yolculuklar düzenler.',
                    'Business Class uçuş, evden VIP transfer, seçkin restoranlar ve özel girişler dahil her şey tek fiyattadır. Balayı rotaları, fotoğraf turları ve kişiye özel seyahat danışmanlığı da sunulur.',
                    'Rotalar ve randevu için: '.$prive),
                'Luxury Private Journeys (Stoa Privé)', $p(
                    'Our group company Stoa Privé organises luxury journeys from Istanbul for small groups of no more than 20 guests, to remarkable places around the world and in Türkiye.',
                    'Business Class flights, VIP transfers from your home, fine dining and private access are all included in one price. Honeymoon routes, photography tours and a personal travel adviser are also available.',
                    'Routes and appointments: '.$prive.'.'),
            ]],
        ];

        foreach (Service::all() as $service) {
            $sections = $fix($service->sections ?? [], $tr);
            $enData = $service->en ?? [];
            $enSections = $fix($enData['sections'] ?? [], $en);

            // Binek araç bölümünde yanlışlıkla "VIP araçları" yazıyordu.
            foreach ($sections as $i => $s) {
                if (str_contains($s['title'] ?? '', 'Binek')) {
                    $sections[$i]['body'] = str_replace('ihtiyaç duyacağınız VIP araçları', 'ihtiyaç duyacağınız binek araçları', $s['body'] ?? '');
                }
            }

            foreach ($newSections[$service->slug] ?? [] as [$after, $title, $body, $enTitle, $enBody]) {
                if (collect($sections)->contains('title', $title)) {
                    continue;
                }
                $at = $after === null ? false : collect($sections)->search(fn ($s) => ($s['title'] ?? null) === $after);
                $pos = $at === false ? count($sections) : $at + 1;
                array_splice($sections, $pos, 0, [['title' => $title, 'body' => $body, 'media_ids' => []]]);
                // İngilizce bölümler Türkçe ile aynı sırada olmalı.
                if (count($enSections) >= $pos) {
                    array_splice($enSections, $pos, 0, [['title' => $enTitle, 'body' => $enBody]]);
                }
            }

            $service->sections = $sections;
            if ($enSections) {
                $enData['sections'] = $enSections;
            }

            if ($service->slug === 'transfer-hizmetleri') {
                if ($service->meta_description === 'Hatay, Gaziantep, Adana ve Mersin’de otobüs, midibüs, VIP ve binek araç tahsisi; GoTransfer TR ile 10 havalimanından sabit fiyatlı VIP transfer.') {
                    $service->meta_description = 'Hatay, Gaziantep, Adana ve Mersin’de otobüs, midibüs ve VIP araç tahsisi; GoTransfer TR ile havalimanı VIP transfer, Stoa Rent a Car ile araç kiralama.';
                }
                if (($enData['meta_description'] ?? null) === 'Coach, midibus, VIP and car hire with driver in Hatay, Gaziantep, Adana and Mersin, plus fixed-price airport VIP transfers from 10 airports with GoTransfer TR.') {
                    $enData['meta_description'] = 'Coach, midibus and VIP vehicle hire in Hatay, Gaziantep, Adana and Mersin, airport VIP transfers with GoTransfer TR and car rental with Stoa Rent a Car.';
                }
            }
            if ($service->slug === 'rehber-ve-tur-hizmetleri') {
                if ($service->meta_description === 'Hatay, Gaziantep ve Adana kalkışlı kültür turları, yurt dışı turlar, gurme turları ve kişiye özel turlar. Bölgeyi bilen rehberler ve seyahat sigortası.') {
                    $service->meta_description = 'Hatay, Gaziantep ve Adana kalkışlı kültür turları, yurt dışı ve gurme turları, kişiye özel turlar ve Stoa Privé ile lüks özel yolculuklar.';
                }
                if (($enData['meta_description'] ?? null) === 'Cultural tours from Hatay, Gaziantep and Adana, international tours, food tours and tailor-made trips with local guides and travel insurance.') {
                    $enData['meta_description'] = 'Cultural tours from Hatay, Gaziantep and Adana, international and food tours, tailor-made trips and luxury private journeys with Stoa Privé.';
                }
            }
            $service->en = $enData ?: null;
            $service->save();
        }

        foreach (Page::all() as $page) {
            $page->content = $fix($page->content ?? [], $tr);
            $enData = $page->en ?? [];
            if (isset($enData['content'])) {
                $enData['content'] = $fix($enData['content'], $en);
            }
            if ($page->slug === 'grup-sirketleri') {
                if ($page->meta_title === 'Grup Şirketlerimiz | SDS Cyprus ve GoTransfer TR | STOA Travel') {
                    $page->meta_title = 'Grup Şirketlerimiz | SDS Cyprus, GoTransfer, Rent a Car, Privé';
                }
                if ($page->meta_description === 'STOA Travel grup şirketleri: fuar ve kongre standları için SDS Cyprus, havalimanı VIP transfer için GoTransfer TR.') {
                    $page->meta_description = 'STOA Travel grup şirketleri: SDS Cyprus fuar standları, GoTransfer TR havalimanı transferi, Stoa Rent a Car araç kiralama ve Stoa Privé lüks özel turlar.';
                }
                if (($enData['meta_title'] ?? null) === 'Group Companies | SDS Cyprus and GoTransfer TR | STOA Travel') {
                    $enData['meta_title'] = 'Group Companies | SDS Cyprus, GoTransfer, Rent a Car, Privé';
                }
                if (($enData['meta_description'] ?? null) === 'STOA Travel group companies: SDS Cyprus for exhibition and congress stands, GoTransfer TR for fixed-price airport VIP transfers.') {
                    $enData['meta_description'] = 'STOA Travel group companies: SDS Cyprus exhibition stands, GoTransfer TR airport transfers, Stoa Rent a Car car rental and Stoa Privé luxury private journeys.';
                }
            }
            $page->en = $enData ?: null;
            $page->save();
        }
    }
}
