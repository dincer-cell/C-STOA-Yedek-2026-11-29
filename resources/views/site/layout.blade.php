@php
    $s = \App\Models\Setting::all_();
    $metaTitle = trim($__env->yieldContent('title')) ?: 'STOA Travel & Organizasyon';
    $metaDesc = trim($__env->yieldContent('description')) ?: $s['default_meta_description'];
    $canonical = 'https://'.config('site.canonical_host').(request()->path() === '/' ? '/' : '/'.request()->path());
    $nav = \App\Models\Service::published()->get(['slug', 'title', 'menu_group'])->groupBy('menu_group');
    $tel = preg_replace('/[^0-9+]/', '', $s['phone']);
    $noindex = config('site.noindex') || config('site.preview');
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 160) }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)<meta name="robots" content="noindex, nofollow">@endif
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 200) }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if (trim($__env->yieldContent('og_image')))<meta property="og:image" content="@yield('og_image')">@endif
    <meta property="og:locale" content="tr_TR">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ config('site.legacy_media_base') }}/images/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ config('site.legacy_media_base') }}/images/favicon/apple-icon-180x180.png">
    <meta name="theme-color" content="#f6f1e8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'TravelAgency',
        'name' => 'STOA Travel & Organizasyon', 'legalName' => $s['company_name'],
        'url' => 'https://'.config('site.canonical_host').'/', 'telephone' => $s['phone'], 'email' => $s['email'],
        'logo' => config('site.legacy_media_base').'/images/stoa-logo.svg',
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Sanko Park AVM No:23/2B02, Maraşel Fevzi Çakmak Bulvarı', 'addressLocality' => 'Şehitkamil', 'addressRegion' => 'Gaziantep', 'postalCode' => '27060', 'addressCountry' => 'TR'],
        'sameAs' => array_values(array_filter([$s['instagram'], $s['facebook']])),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @if (app()->isProduction() && ! config('site.preview') && $s['gtm_id'])
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $s['gtm_id'] }}');</script>
    @endif
</head>
<body>
<a class="skip" href="#icerik">İçeriğe geç</a>
<header class="site-header">
    <div class="wrap header-inner">
        <a href="{{ url('/') }}" class="logo" aria-label="STOA Travel & Organizasyon ana sayfa">
            <img src="{{ config('site.legacy_media_base') }}/images/stoa-logo.svg" alt="STOA Travel & Organizasyon" width="150" height="75">
        </a>
        <button class="nav-toggle" aria-expanded="false" aria-controls="ana-menu"><span></span><span class="sr">Menü</span></button>
        <nav id="ana-menu" class="main-nav" aria-label="Ana menü">
            <ul>
                @foreach (\App\Models\Service::GROUPS as $key => $label)
                    @if (isset($nav[$key]))
                    <li class="has-sub">
                        <button class="sub-toggle" aria-expanded="false">{{ $label }}</button>
                        <ul class="sub">
                            @foreach ($nav[$key] as $item)
                                <li><a href="{{ url($item->slug) }}" @if(request()->is($item->slug)) aria-current="page" @endif>{{ $item->title }}</a></li>
                            @endforeach
                            @if ($key === 'transfer')
                                <li><a href="https://gotransfertr.com/" rel="noopener">Havalimanı transferi ↗</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif
                @endforeach
                <li><a href="{{ url('hakkimizda') }}" @if(request()->is('hakkimizda')) aria-current="page" @endif>Hakkımızda</a></li>
                <li><a href="{{ url('iletisim') }}" @if(request()->is('iletisim')) aria-current="page" @endif>İletişim</a></li>
                <li class="nav-cta"><a class="btn btn-primary" href="{{ url('kongre-hizmetleri') }}#teklif">Teklif alın</a></li>
            </ul>
        </nav>
    </div>
</header>

<main id="icerik">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <img src="{{ config('site.legacy_media_base') }}/images/stoa-logo.svg" alt="STOA" width="140" height="70" class="footer-logo">
            <p class="muted">Stoa, Antik Yunan mimarisinde agoranın yanında yer alan, üstü kapalı, sütunlu galeridir.</p>
        </div>
        <div>
            <h2 class="footer-h">Hizmetler</h2>
            <ul class="plain">
                @foreach ($nav->flatten() as $item)
                    <li><a href="{{ url($item->slug) }}">{{ $item->title }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="footer-h">İletişim</h2>
            <address>{!! nl2br(e($s['address'])) !!}</address>
            <p><a href="tel:{{ $tel }}">{{ $s['phone'] }}</a><br><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p>
            <p class="social">
                @if ($s['instagram'])<a href="{{ $s['instagram'] }}" rel="noopener">Instagram</a>@endif
                @if ($s['facebook'])<a href="{{ $s['facebook'] }}" rel="noopener">Facebook</a>@endif
            </p>
        </div>
        <div class="badges">
            <a href="{{ $s['tursab_url'] }}" rel="noopener" target="_blank"><img src="{{ config('site.legacy_media_base') }}/images/tursab-dds-12818.webp" alt="TÜRSAB Dijital Doğrulama Sistemi, belge no {{ $s['tursab_no'] }}" width="120" loading="lazy"></a>
            @if ($s['iata'])<img src="{{ config('site.legacy_media_base') }}/images/IATA_logo.webp" alt="IATA akredite acente" width="90" loading="lazy">@endif
        </div>
    </div>
    <div class="wrap copyright">© {{ date('Y') }} {{ $s['company_name'] }} · A Grubu Seyahat Acentesi, TÜRSAB belge no {{ $s['tursab_no'] }}</div>
</footer>

@if ($s['whatsapp'])
<a class="wa" href="https://wa.me/{{ preg_replace('/\D/', '', $s['whatsapp']) }}" rel="noopener" aria-label="WhatsApp ile yazın">WhatsApp</a>
@endif

<dialog class="lightbox" id="lightbox" aria-label="Görsel"><button class="lb-close" aria-label="Kapat">×</button><img alt=""></dialog>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
