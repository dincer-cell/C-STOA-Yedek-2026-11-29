<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\MediaItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * 1 Aralık 2026 içerik güncellemesi. Tekrar çalıştırılabilir:
 * metin düzeltmeleri, yeni bölümler, grup şirketleri, SEO alanları ve İngilizce içerik.
 * Panelde elle değiştirilmiş alanlara dokunmaz (yalnızca eşleşen metni düzeltir, boş alanı doldurur).
 */
class Guncelleme202612Seeder extends Seeder
{
    public function run(): void
    {
        $fixes = require database_path('data/metin-duzeltmeleri.php');
        $data = require database_path('data/icerik-2026-12.php');
        $fix = function ($value) use (&$fix, $fixes) {
            if (is_array($value)) {
                return array_map($fix, $value);
            }

            return is_string($value) ? str_replace(array_keys($fixes), array_values($fixes), $value) : $value;
        };

        foreach (Service::all() as $service) {
            $service->title = $fix($service->title);
            $service->subtitle = $fix($service->subtitle);
            $sections = $fix($service->sections ?? []);

            foreach ($data['new_sections'][$service->slug] ?? [] as [$after, $title, $body]) {
                if (collect($sections)->contains('title', $title)) {
                    continue;
                }
                $new = ['title' => $title, 'body' => $body, 'media_ids' => []];
                $at = $after === null ? false : collect($sections)->search(fn ($s) => ($s['title'] ?? null) === $after);
                $at === false ? $sections[] = $new : array_splice($sections, $at + 1, 0, [$new]);
            }
            $service->sections = $sections;

            [$metaTitle, $metaDesc] = $data['meta'][$service->slug] ?? [null, null];
            if ($metaTitle && (! $service->meta_title || $service->meta_title === $service->title.' | STOA Travel & Organizasyon')) {
                $service->meta_title = $metaTitle;
            }
            if ($metaDesc && ! $service->meta_description) {
                $service->meta_description = $metaDesc;
            }

            if ($en = $data['services_en'][$service->slug] ?? null) {
                $current = $service->en ?? [];
                $sectionsEn = array_map(fn ($s) => ['title' => $s[0], 'body' => $s[1]], $en['sections']);
                unset($en['sections']);
                $service->en = array_merge($en, array_filter($current, fn ($v) => filled($v)), [
                    'sections' => filled($current['sections'] ?? null) ? $current['sections'] : $sectionsEn,
                ]);
            }
            $service->save();
        }

        foreach (Page::all() as $page) {
            $page->content = $fix($page->content ?? []);
            if ($page->slug === 'hakkimizda') {
                $page->content = collect($page->content)->map(function ($block) use ($data) {
                    if (($block['type'] ?? null) === 'text' && str_contains($block['data']['body'] ?? '', 'IATA acente olarak')) {
                        $block['data']['body'] = $data['hakkimizda_body'];
                    }

                    return $block;
                })->all();
            }
            [$metaTitle, $metaDesc] = $data['page_meta'][$page->slug] ?? [null, null];
            if ($metaTitle && ! $page->meta_title) {
                $page->meta_title = $metaTitle;
            }
            if ($metaDesc && (! $page->meta_description || str_contains($page->meta_description, 'Turunual'))) {
                $page->meta_description = $metaDesc;
            }
            if ($en = $data['pages_en'][$page->slug] ?? null) {
                $page->en = array_merge($en, array_filter($page->en ?? [], fn ($v) => filled($v)));
            }
            $page->save();
        }

        // Grup şirketleri: eski 4 site gizlenir, SDS Cyprus ve GoTransfer TR gösterilir.
        Brand::whereIn('name', $data['hide_brands'])->update(['is_visible' => false]);
        foreach ($data['brands'] as $key => [$name, $url, $desc, $descEn, $logo, $color, $sort]) {
            $media = MediaItem::firstOrCreate(['disk' => 'uploads', 'path' => $logo], [
                'type' => 'image', 'title' => $name.' logo', 'folder' => 'Logolar ve marka', 'alt' => $name,
            ]);
            $brand = Brand::where('name', $key)->orWhere('name', $name)->first() ?? new Brand;
            $brand->fill([
                'name' => $name, 'url' => $url, 'description' => $desc, 'color' => $color,
                'logo_media_id' => $media->id, 'sort' => $sort, 'is_visible' => true,
                'en' => array_merge(['description' => $descEn], array_filter($brand->en ?? [], fn ($v) => filled($v))),
            ])->save();
        }

        // Ayarlar: düzeltilmiş Türkçe metinler (İngilizceler Setting::DEFAULTS içinde).
        $settings = Setting::all_();
        $put = [];
        foreach (['hero_text', 'default_meta_description'] as $key) {
            $fixed = $fix($settings[$key] ?? '');
            if ($fixed !== ($settings[$key] ?? '') && Setting::where('key', $key)->exists()) {
                $put[$key] = $fixed;
            }
        }
        if ($put) {
            Setting::put($put);
        }
        Cache::forget('site.settings');
    }
}
