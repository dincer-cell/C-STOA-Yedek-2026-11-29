<?php

namespace App\Http\Controllers;

use App\Models\Brand;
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

        return view('legacy.home', [
            'services' => Service::published()->with('video')->get(),
            'heroVideos' => $heroVideos,
        ]);
    }

    public function show(string $slug)
    {
        if ($service = Service::where('slug', $slug)->where('is_published', true)->first()) {
            $mediaIds = collect($service->sections)->pluck('media_ids')->flatten()->filter()->unique();

            return view('legacy.service', [
                'service' => $service,
                'media' => MediaItem::whereIn('id', $mediaIds)->where('usage_allowed', true)->get()->keyBy('id'),
            ]);
        }

        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $view = match ($slug) {
            'iletisim' => 'legacy.contact',
            'grup-sirketleri' => 'legacy.brands',
            default => 'legacy.page',
        };

        return view($view, ['page' => $page]);
    }

    public function sitemap(): Response
    {
        $urls = collect([['loc' => url('/'), 'lastmod' => Service::max('updated_at')]]);
        foreach (Service::published()->get() as $s) {
            $urls->push(['loc' => url($s->slug), 'lastmod' => $s->updated_at]);
        }
        foreach (Page::where('is_published', true)->get() as $p) {
            $urls->push(['loc' => url($p->slug), 'lastmod' => $p->updated_at]);
        }

        return response()->view('legacy.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction() && ! config('site.noindex')
            ? ['User-agent: *', 'Disallow: /panel', 'Sitemap: '.url('sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }
}
