<?php

namespace App\Http\Controllers;

use App\Models\MediaItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    public function home()
    {
        $heroVideos = collect([1, 2, 3])
            ->map(fn ($i) => Setting::get_("hero_video_$i"))
            ->filter()
            ->map(fn ($id) => MediaItem::find($id))
            ->filter();

        view()->share('alternates', ['tr' => url('/'), 'en' => url('en')]);

        return view('legacy.home', [
            'services' => Service::published()->with('video')->get(),
            'heroVideos' => $heroVideos,
        ]);
    }

    public function show(string $slug)
    {
        $en = app()->getLocale() === 'en';
        [$model, $type] = $this->find($slug, $en);
        abort_unless($model, 404);

        // Türkçe adresle gelinen İngilizce sayfa ya da tersi: doğru adrese kalıcı yönlendir.
        if ($model->slugFor(app()->getLocale()) !== $slug) {
            return redirect($model->localUrl(), 301);
        }

        view()->share('alternates', ['tr' => $model->localUrl('tr'), 'en' => $model->localUrl('en')]);

        if ($type === 'service') {
            $mediaIds = collect($model->sections)->pluck('media_ids')->flatten()->filter()->unique();

            return view('legacy.service', [
                'service' => $model,
                'media' => MediaItem::whereIn('id', $mediaIds)->where('usage_allowed', true)->get()->keyBy('id'),
            ]);
        }

        $view = match ($model->slug) {
            'iletisim' => 'legacy.contact',
            'grup-sirketleri' => 'legacy.brands',
            default => 'legacy.page',
        };

        return view($view, ['page' => $model]);
    }

    /** Slug'a göre yayımlanmış hizmet ya da sayfa (İngilizcede önce İngilizce slug). */
    private function find(string $slug, bool $en): array
    {
        foreach ([[Service::class, 'service'], [Page::class, 'page']] as [$class, $type]) {
            $items = $class::where('is_published', true)->get();
            $hit = ($en ? $items->first(fn ($m) => data_get($m->en, 'slug') === $slug) : null)
                ?? $items->firstWhere('slug', $slug);
            if ($hit) {
                return [$hit, $type];
            }
        }

        return [null, null];
    }

    public function sitemap(): Response
    {
        $urls = collect([[
            'loc' => url('/'), 'lastmod' => Service::max('updated_at'),
            'alt' => ['tr' => url('/'), 'en' => url('en')],
        ], [
            'loc' => url('en'), 'lastmod' => Service::max('updated_at'),
            'alt' => ['tr' => url('/'), 'en' => url('en')],
        ]]);
        $models = Service::published()->get()->concat(Page::where('is_published', true)->get());
        foreach ($models as $m) {
            $alt = ['tr' => $m->localUrl('tr'), 'en' => $m->localUrl('en')];
            $urls->push(['loc' => $alt['tr'], 'lastmod' => $m->updated_at, 'alt' => $alt]);
            $urls->push(['loc' => $alt['en'], 'lastmod' => $m->updated_at, 'alt' => $alt]);
        }

        return response()->view('legacy.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction() && ! config('site.noindex')
            ? ['User-agent: *', 'Disallow: /panel', 'Disallow: /livewire', 'Sitemap: '.url('sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }
}
