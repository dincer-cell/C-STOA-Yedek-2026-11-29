@php
    use App\Models\Setting;
    use Illuminate\Support\Str;
    $s = Setting::all_();
    $isEn = app()->getLocale() === 'en';
    $site = $isEn ? 'STOA Travel & Organization' : 'STOA Travel & Organizasyon';
    $media = rtrim(config('site.legacy_media_base'), '/');
    $clean = fn ($t) => trim(preg_replace('/\s+/u', ' ', strip_tags(preg_replace('/<[^>]+>/', ' ', html_entity_decode((string) $t, ENT_QUOTES | ENT_HTML5, 'UTF-8')))));
    $metaTitle = $clean($__env->yieldContent('title')) ?: $site;
    $metaDesc = Str::limit($clean($__env->yieldContent('description')) ?: $clean(Setting::t('default_meta_description')), 158, '…');
    $origin = 'https://'.config('site.canonical_host');
    $canonical = $origin.(request()->path() === '/' ? '/' : '/'.request()->path());
    $alternates = collect($alternates ?? [])->map(fn ($u) => $origin.(parse_url($u, PHP_URL_PATH) ?: '/'));
    $noindex = config('site.noindex') || config('site.preview');
    $tracking = app()->isProduction() && ! config('site.preview');
    $brands = \App\Models\Brand::where('is_visible', true)->orderBy('sort')->get();
    $footerServices = \App\Models\Service::published()->get();
    $pages = \App\Models\Page::where('is_published', true)->get()->keyBy('slug');
    $v = fn ($f) => asset($f).'?v='.@filemtime(public_path($f));
    $home = $isEn ? url('en') : url('/');
    $menu = collect([
        ['hakkimizda', null],
        [null, __('Hizmetlerimiz')],
        ['grup-sirketleri', null],
        ['iletisim', null],
    ])->map(fn ($m) => $m[0]
        ? (isset($pages[$m[0]]) ? [$pages[$m[0]]->localUrl(), $pages[$m[0]]->loc('title')] : null)
        : [$home.'#hizmetlerimiz', $m[1]])->filter();
    $other = $isEn ? 'tr' : 'en';
    $switchUrl = $alternates[$other] ?? ($isEn ? url('/') : url('en'));
    $ogImage = trim($__env->yieldContent('og_image')) ?: $media.'/images/content/kongre-hizmetleri/sahne/1.jpeg';
    $addr = preg_split('/\R/', trim($s['address']));
@endphp
<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'tr' }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}" />
    <meta name="author" content="{{ $site }}" />
    <meta name="robots" content="{{ $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' }}" />
    <link rel="canonical" href="{{ $canonical }}" />
    @foreach ($alternates as $lang => $href)
    <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}" />
    @endforeach
    @if ($alternates->isNotEmpty())
    <link rel="alternate" hreflang="x-default" href="{{ $alternates['tr'] ?? $canonical }}" />
    @endif
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ $site }}" />
    <meta property="og:title" content="{{ $metaTitle }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:url" content="{{ $canonical }}" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:locale" content="{{ $isEn ? 'en_GB' : 'tr_TR' }}" />
    <meta property="og:locale:alternate" content="{{ $isEn ? 'tr_TR' : 'en_GB' }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="preconnect" href="https://stoa-resource.s3.eu-central-1.amazonaws.com" crossorigin />
    <link rel="preload" href="{{ asset('assets/fonts/Inter-ExtraBold.woff2') }}" as="font" type="font/woff2" crossorigin />

    @if ($tracking && $s['gtm_id'])
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','{{ $s['gtm_id'] }}');</script>
    <!-- End Google Tag Manager -->
    @endif

    @foreach ([57, 60, 72, 76, 114, 120, 144, 152, 180] as $size)
    <link rel="apple-touch-icon" sizes="{{ $size }}x{{ $size }}" href="{{ $media }}/images/favicon/apple-icon-{{ $size }}x{{ $size }}.png" />
    @endforeach
    <link rel="icon" type="image/png" sizes="192x192" href="{{ $media }}/images/favicon/android-icon-192x192.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $media }}/images/favicon/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="96x96" href="{{ $media }}/images/favicon/favicon-96x96.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $media }}/images/favicon/favicon-16x16.png" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta name="msapplication-TileImage" content="{{ $media }}/images/favicon/ms-icon-144x144.png" />
    <meta name="theme-color" content="#ffffff" />

    <link rel="stylesheet" href="{{ $v('assets/vendor/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/vendor/line-awesome/css/line-awesome.min.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/vendor/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/main.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/hamburger.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/lightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/panel-ekleri.css') }}" />

    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'TravelAgency', '@id' => $origin.'/#organization',
        'name' => 'STOA Travel & Organizasyon', 'alternateName' => 'STOA Travel & Organization', 'legalName' => $s['company_name'],
        'url' => $origin.'/', 'telephone' => $s['phone'], 'email' => $s['email'],
        'logo' => asset('assets/images/stoa-logo.svg'), 'image' => $ogImage,
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => trim(implode(' ', array_slice($addr, 0, -1)), ' ,'),
            'postalCode' => '27060', 'addressLocality' => 'Şehitkamil', 'addressRegion' => 'Gaziantep', 'addressCountry' => 'TR'],
        'areaServed' => ['Hatay', 'Gaziantep', 'Adana', 'Mersin', 'Kuzey Kıbrıs'],
        'sameAs' => array_values(array_filter([$s['instagram'], $s['facebook']])),
        'subOrganization' => $brands->map(fn ($b) => ['@type' => 'Organization', 'name' => $b->name, 'url' => $b->url])->values()->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @yield('jsonld')

    @if ($tracking && $s['ga_id'])
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $s['ga_id'] }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag() { dataLayer.push(arguments); }
      gtag("js", new Date());
      gtag("config", "{{ $s['ga_id'] }}");
    </script>
    @endif
  </head>
  <body class="@yield('body_class')">
    @if ($tracking && $s['gtm_id'])
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $s['gtm_id'] }}"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <div id="preloader"></div>

    <section class="top-header">
      <div class="navigation-sec">
        <a href="{{ $home }}" aria-label="{{ __('STOA Travel ana sayfa') }}">
          <div class="logo">
            <img src="{{ asset('assets/images/stoa-logo.svg') }}" alt="{{ $site }}" width="160" height="105" />
          </div>
        </a>
        <a class="lang-switch" href="{{ $switchUrl }}" hreflang="{{ $other }}" lang="{{ $other }}" title="{{ $isEn ? 'Türkçe' : 'English' }}">{{ strtoupper($other) }}</a>
        <button class="hamburger" type="button" aria-label="{{ __('Menü') }}" aria-expanded="false" aria-controls="site-menu">
          <div class="hamburger--container">
            <div class="hamburger--bars"></div>
          </div>
        </button>
      </div>

      <div class="fsmenu" id="site-menu">
        <div class="fsmenu--container">
          <div class="fsmenu--text-block">
            <div class="fsmenu--text-container">
              <ul class="fsmenu--list">
                @foreach ($menu as [$href, $label])
                  @php $words = explode(' ', $label); @endphp
                  <li class="fsmenu--list-element">
                    <a href="{{ $href }}">
                      <span>{{ $label }}</span>
                    </a>
                    <div class="fsmenu--scrolling-text" aria-hidden="true">
                      @for ($i = 0; $i < 5; $i++)<span>{{ $words[$i % count($words)] }}</span>@endfor
                    </div>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>

      @yield('top')
    </section>

    @yield('content')

    <footer class="bd-footer py-5 mt-5 bg-light">
      <div class="container py-5">
        <div class="row">
          <div class="col-lg-3 mb-3 text-center">
            <a class="d-inline-flex align-items-center mb-2 link-dark text-decoration-none footer-logo" href="{{ $home }}" aria-label="STOA Travel">
              <img src="{{ asset('assets/images/stoa-logo.svg') }}" alt="{{ $site }}" width="160" height="105" loading="lazy" />
            </a>
            <ul class="list-unstyled small text-muted">
              <li class="mb-2">{{ Setting::t('footer_text') }}</li>
            </ul>
          </div>
          <div class="col-6 col-lg-2 offset-lg-1 mb-3">
            <h5>{{ __('Neler Yapıyoruz?') }}</h5>
            <ul class="list-unstyled">
              @foreach ($footerServices as $fs)
                <li class="mb-2"><a href="{{ $fs->localUrl() }}">{{ $fs->loc('title') }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-6 col-lg-2 mb-3">
            <h5>{{ __('Online Hizmetlerimiz') }}</h5>
            <ul class="list-unstyled">
              @foreach ($brands as $b)
                <li class="mb-2"><a href="{{ $b->url }}" target="_blank" rel="noopener">{{ $b->name }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-6 col-lg-2 mb-3">
            <h5>{{ __('Sosyal Medya') }}</h5>
            <ul class="list-unstyled">
              @if ($s['facebook'])
              <li class="mb-2">
                <a href="{{ $s['facebook'] }}" target="_blank" rel="noopener"><i class="la la-facebook-official social-icon social-text"></i>
                  <span class="social-text">/{{ trim(parse_url($s['facebook'], PHP_URL_PATH), '/') }}</span></a>
              </li>
              @endif
              @if ($s['instagram'])
              <li class="mb-2">
                <a href="{{ $s['instagram'] }}" target="_blank" rel="noopener"><i class="la la-instagram social-icon social-text"></i>
                  <span class="social-text">/{{ trim(parse_url($s['instagram'], PHP_URL_PATH), '/') }}</span></a>
              </li>
              @endif
            </ul>
          </div>

          <div class="col-6 col-lg-2 mb-3">
            <div class="tursab text-center">
              <a href="{{ $s['tursab_url'] }}" target="_blank" rel="noopener">
                <img class="img-fluid" src="{{ $media }}/images/tursab-dds-12818.webp" alt="TÜRSAB DDS 12818" loading="lazy" width="200" height="90" />
              </a>
            </div>
            <div class="iata text-center mt-3">
              <img class="img-fluid" src="{{ $media }}/images/IATA_logo.webp" alt="IATA" loading="lazy" width="120" height="76" />
            </div>
          </div>
        </div>
      </div>
    </footer>
    <div class="container-fluid">
      <div class="text-center">
        <p class="copyright mt-3">{{ str_replace('{yil}', date('Y'), Setting::t('copyright')) }}</p>
      </div>
    </div>

    @hasSection('mosaic')<div class="bg"></div>@endif

    <button onclick="topFunction()" id="upBtn" title="{{ __('Sayfa başına dön') }}" aria-label="{{ __('Sayfa başına dön') }}">
      <i class="la la-chevron-up" aria-hidden="true"></i>
    </button>

    <script src="{{ $v('assets/vendor/jquery.min.js') }}"></script>
    <script src="{{ $v('assets/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ $v('assets/js/main.js') }}"></script>
    <script src="{{ $v('assets/js/wow.min.js') }}"></script>
    <script src="{{ $v('assets/js/lightbox.min.js') }}"></script>
    <script src="{{ $v('assets/js/panel-ekleri.js') }}"></script>
    <script>
      new WOW({ mobile: false }).init();
      // Yükleme ekranı: tüm videoları beklemeden, sayfa iskeleti hazır olunca kalkar.
      (function () {
        var loader = document.getElementById("preloader");
        var hide = function () { if (loader) loader.style.display = "none"; };
        if (document.readyState !== "loading") hide(); else document.addEventListener("DOMContentLoaded", hide);
        setTimeout(hide, 1500);
      })();
    </script>
  </body>
</html>
