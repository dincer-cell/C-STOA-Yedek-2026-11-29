<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\MediaItem;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    public function home()
    {
        $services = Service::published()->with(['cover', 'video'])->get();
        $heroId = Setting::get_('hero_media_id');

        return view('site.home', [
            'hero' => $heroId ? MediaItem::find($heroId) : MediaItem::where('path', 'images/content/kongre-hizmetleri/sahne/1.jpeg')->first(),
            'kongre' => $services->firstWhere('slug', 'kongre-hizmetleri'),
            'groups' => $services->groupBy('menu_group'),
            'projects' => Project::visible()->with('cover')->take(6)->get(),
            'tours' => Tour::published()->where('is_featured', true)->with('cover')->take(3)->get(),
            'brands' => Brand::where('is_visible', true)->with('logo')->orderBy('sort')->get(),
        ]);
    }

    public function show(string $slug)
    {
        if ($service = Service::where('slug', $slug)->where('is_published', true)->first()) {
            $tours = $slug === 'rehber-ve-tur-hizmetleri' ? Tour::published()->with('cover')->get() : collect();
            $mediaIds = collect($service->sections)->pluck('media_ids')->flatten()->filter()->unique();
            $media = MediaItem::whereIn('id', $mediaIds)->where('usage_allowed', true)->get()->keyBy('id');

            return view('site.service', compact('service', 'tours', 'media') + [
                'related' => Service::published()->where('id', '!=', $service->id)->where('menu_group', $service->menu_group)->get(),
            ]);
        }

        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $view = match ($slug) {
            'iletisim' => 'site.contact',
            'grup-sirketleri' => 'site.brands',
            default => 'site.page',
        };

        return view($view, [
            'page' => $page,
            'brands' => Brand::where('is_visible', true)->with('logo')->orderBy('sort')->get(),
        ]);
    }

    public function tour(Tour $tour)
    {
        abort_unless($tour->is_published, 404);

        return view('site.tour', ['tour' => $tour, 'gallery' => Tour::mediaList($tour->gallery)]);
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
        foreach (Tour::published()->get() as $t) {
            $urls->push(['loc' => route('tour', $t), 'lastmod' => $t->updated_at]);
        }

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction() && ! config('site.noindex')
            ? ['User-agent: *', 'Disallow: /panel', 'Sitemap: '.url('sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }
}
