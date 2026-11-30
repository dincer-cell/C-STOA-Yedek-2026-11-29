<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Eski adresleri tek adımda doğru adrese 301 ile gönderir:
 * www → www'siz, sondaki "/" , /index ve .html, panelde tanımlı yönlendirmeler.
 */
class LegacyUrls
{
    public function handle(Request $request, Closure $next)
    {
        if (! in_array($request->method(), ['GET', 'HEAD'], true) || $request->is('panel*', 'livewire*', 'filament*', 'storage*', 'kurulum', 'up')) {
            return $next($request);
        }

        $host = config('site.canonical_host');
        $path = '/'.trim($request->path(), '/');
        $target = $path;

        $map = Cache::remember('site.redirects', 600, fn () => Schema::hasTable('redirects')
            ? Redirect::where('is_active', true)->get(['from_path', 'to_path', 'status_code'])->keyBy('from_path')->all()
            : []);

        $key = Redirect::normalize($path);
        if (isset($map[$key])) {
            Redirect::where('from_path', $key)->increment('hits');
            $target = $map[$key]->to_path;
        } elseif (str_ends_with($path, '.html')) {
            $target = substr($path, 0, -5);
        }

        $wrongHost = app()->isProduction() && $host && $request->getHost() !== $host && $request->getHost() === 'www.'.$host;
        $trailing = $request->getPathInfo() !== '/' && str_ends_with($request->getPathInfo(), '/');

        if ($target !== $path || $wrongHost || $trailing) {
            $base = $wrongHost ? 'https://'.$host : $request->getSchemeAndHttpHost();
            $qs = $request->getQueryString();
            $url = str_starts_with($target, 'http') ? $target : $base.($target === '/' ? '/' : '/'.ltrim($target, '/'));

            return redirect()->to($url.($qs ? '?'.$qs : ''), isset($map[$key]) ? $map[$key]->status_code : 301);
        }

        return $next($request);
    }
}
