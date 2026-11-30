@php
    $s = \App\Models\Setting::all_();
    $media = rtrim(config('site.legacy_media_base'), '/');
    $metaTitle = trim($__env->yieldContent('title')) ?: 'STOA Travel & Organizasyon';
    $metaDesc = trim($__env->yieldContent('description')) ?: $s['default_meta_description'];
    $canonical = 'https://'.config('site.canonical_host').(request()->path() === '/' ? '/' : '/'.request()->path());
    $noindex = config('site.noindex') || config('site.preview');
    $tracking = app()->isProduction() && ! config('site.preview');
    $brands = \App\Models\Brand::where('is_visible', true)->orderBy('sort')->get();
    $footerServices = \App\Models\Service::published()->get(['slug', 'title']);
    $v = fn ($f) => asset($f).'?v='.@filemtime(public_path($f));
    $menu = [
        ['hakkimizda', 'Hakkımızda'],
        ['/#hizmetlerimiz', 'Hizmetlerimiz'],
        ['grup-sirketleri', 'Grup Şirketlerimiz'],
        ['iletisim', 'İletişim'],
    ];
@endphp
<!DOCTYPE html>
<html lang="tr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 300) }}" />
    <meta name="author" content="STOA Travel & Organizasyon" />
    <meta name="robots" content="{{ $noindex ? 'noindex, nofollow' : 'index, follow' }}" />
    <link rel="canonical" href="{{ $canonical }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $metaTitle }}" />
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 200) }}" />
    <meta property="og:url" content="{{ $canonical }}" />
    <meta property="og:image" content="{{ $media }}/images/stoa-logo.svg" />
    <meta property="og:locale" content="tr_TR" />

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

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/line-awesome/css/line-awesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/main.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/hamburger.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ $v('assets/css/panel-ekleri.css') }}" />

    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'TravelAgency',
        'name' => 'STOA Travel & Organizasyon', 'legalName' => $s['company_name'],
        'url' => 'https://'.config('site.canonical_host').'/', 'telephone' => $s['phone'], 'email' => $s['email'],
        'logo' => $media.'/images/stoa-logo.svg',
        'sameAs' => array_values(array_filter([$s['instagram'], $s['facebook']])),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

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
        <a href="{{ url('/') }}" aria-label="STOA Travel & Organizasyon ana sayfa">
          <div class="logo">
            <img src="{{ $media }}/images/stoa-logo.svg" alt="STOA Travel & Organizasyon" />
          </div>
        </a>
        <button class="hamburger" type="button" aria-label="Menü" aria-expanded="false" aria-controls="site-menu">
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
                    <a href="{{ str_starts_with($href, '/') ? url($href) : url($href) }}">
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
            <a class="d-inline-flex align-items-center mb-2 link-dark text-decoration-none footer-logo" href="{{ url('/') }}" aria-label="STOA Travel">
              <img src="{{ $media }}/images/stoa-logo.svg" alt="STOA Travel & Organizasyon" />
            </a>
            <ul class="list-unstyled small text-muted">
              <li class="mb-2">{{ $s['footer_text'] }}</li>
            </ul>
          </div>
          <div class="col-6 col-lg-2 offset-lg-1 mb-3">
            <h5>Neler Yapıyoruz ?</h5>
            <ul class="list-unstyled">
              @foreach ($footerServices as $fs)
                <li class="mb-2"><a href="{{ url($fs->slug) }}">{{ $fs->title }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-6 col-lg-2 mb-3">
            <h5>Online Hizmetlerimiz</h5>
            <ul class="list-unstyled">
              @foreach ($brands as $b)
                <li class="mb-2"><a href="{{ $b->url }}" target="_blank" rel="noopener">{{ $b->name }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-6 col-lg-2 mb-3">
            <h5>Sosyal Medya</h5>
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
                <img class="img-fluid" src="{{ $media }}/images/tursab-dds-12818.webp" alt="TÜRSAB" />
              </a>
            </div>
            <div class="iata text-center mt-3">
              <img class="img-fluid" src="{{ $media }}/images/IATA_logo.webp" alt="IATA" />
            </div>
          </div>
        </div>
      </div>
    </footer>
    <div class="container-fluid">
      <div class="text-center">
        <p class="copyright mt-3">{{ str_replace('{yil}', date('Y'), $s['copyright']) }}</p>
      </div>
    </div>

    @hasSection('mosaic')<div class="bg"></div>@endif

    <button onclick="topFunction()" id="upBtn" title="Sayfa Başına Dön" aria-label="Sayfa başına dön">
      <i class="la la-chevron-up" aria-hidden="true"></i>
    </button>

    <script src="{{ asset('assets/vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ $v('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/lightbox.min.js') }}"></script>
    <script src="{{ $v('assets/js/panel-ekleri.js') }}"></script>
    <script>
      new WOW({ mobile: false }).init();
      var loader = document.getElementById("preloader");
      window.addEventListener("load", function () { loader.style.display = "none"; });
    </script>
  </body>
</html>
