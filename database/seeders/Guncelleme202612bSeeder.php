<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\MediaItem;
use Illuminate\Database\Seeder;

/**
 * 6 Aralık 2026: Stoa Rent a Car ve Stoa Privé grup şirketlerine eklenir, SDS Cyprus logosu yenilenir.
 * Tekrar çalıştırılabilir; panelde değiştirilmiş açıklama ve logolara dokunmaz.
 */
class Guncelleme202612bSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['Stoa Rent a Car', 'https://stoarentacar.com', 'Araç Kiralama', 'Car Rental', 'media/brands/stoa-rentacar-logo.png', '#8C7440', 30],
            ['Stoa Privé', 'https://stoaprive.com', 'Lüks Özel Turlar', 'Luxury Private Journeys', 'media/brands/stoa-prive-logo.png', '#8C7440', 40],
        ];
        foreach ($brands as [$name, $url, $desc, $descEn, $logo, $color, $sort]) {
            $media = $this->media($logo, $name);
            $brand = Brand::where('name', $name)->orWhere('url', $url)->first();
            if (! $brand) {
                $brand = new Brand([
                    'name' => $name, 'url' => $url, 'description' => $desc, 'color' => $color,
                    'sort' => $sort, 'is_visible' => true, 'en' => ['description' => $descEn],
                ]);
            }
            $brand->logo_media_id ??= $media->id;
            $brand->save();
        }

        // SDS Cyprus: yazı logosu yerine gerçek amblemli logo (panelden başka logo seçildiyse dokunma).
        $old = MediaItem::where('disk', 'uploads')->where('path', 'media/brands/sds-cyprus.svg')->first();
        $sds = Brand::where('name', 'SDS Cyprus')->first();
        if ($sds && (! $sds->logo_media_id || ($old && $sds->logo_media_id === $old->id))) {
            $sds->logo_media_id = $this->media('media/brands/sds-cyprus-logo.svg', 'SDS Cyprus')->id;
            $sds->save();
        }
    }

    private function media(string $path, string $name): MediaItem
    {
        return MediaItem::firstOrCreate(['disk' => 'uploads', 'path' => $path], [
            'type' => 'image', 'title' => $name.' logo', 'folder' => 'Logolar ve marka', 'alt' => $name,
        ]);
    }
}
