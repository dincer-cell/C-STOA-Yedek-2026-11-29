@php
    $sites = \App\Models\Brand::where('is_visible', true)->with('logo')->orderBy('sort')->get();
    $anims = ['fadeInLeft', 'fadeInDown', 'fadeInUp', 'fadeInRight'];
@endphp
@if ($sites->isNotEmpty())
    <section class="{{ $sectionClass ?? '' }}" id="online-hizmetler">
      <div class="online-sites">
        <div class="container-fluid">
          @if (! empty($title))
          <div class="header text-center">
            <div class="header-content">
              <h2 class="wow header-text animate__animated animate__fadeIn">{{ $title }}</h2>
              <hr class="wow snake mt-3 animate__animated animate__fadeInLeft" style="margin: auto" />
            </div>
          </div>
          @endif

          <div class="row sites site-links">
            @foreach ($sites as $i => $site)
              @php $color = $site->color ?: '#872828'; @endphp
              <div class="wow animate__animated animate__{{ $anims[$i % 4] }} col-6 col-xl-3 site-link" style="--site-color: {{ $color }}">
                <a href="{{ $site->url }}" target="_blank" rel="noopener">
                  <div class="s-card-x">
                    <div class="s-logo-x">
                      @if ($site->logo)
                        <img src="{{ $site->logo->url }}" alt="{{ $site->name }}" loading="lazy" width="240" height="160" />
                      @else
                        <span class="s-logo-text">{{ $site->name }}</span>
                      @endif
                    </div>
                    <h3 class="s-card-text s-name">{{ $site->name }}</h3>
                  </div>
                </a>
                @if ($site->loc('description'))
                  <span class="s-desc">{{ $site->loc('description') }}</span>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
