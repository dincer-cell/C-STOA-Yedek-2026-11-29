@extends('legacy.layout')
@php
    $s = \App\Models\Setting::all_();
    // Eski tasarımdaki 3 sütunlu kart düzeni: her sütunun kendi kart ve başlık konumu var.
    $columns = [
        ['first' => 'card2', 'next' => 'card5', 'thumb' => 'card2__thumbnail video', 'thumb2' => 'card5__thumbnail', 'title' => 'card__title', 'title2' => 'card4__title', 'line' => 'venom', 'line2' => 'raiden', 'anim' => 'fadeInLeft', 'justify' => 'center'],
        ['first' => 'card3', 'next' => 'card3', 'thumb' => 'card3__thumbnail', 'thumb2' => 'card3__thumbnail', 'title' => 'card2__title', 'title2' => 'card2__title', 'line' => 'liquid', 'line2' => 'ocelot', 'anim' => 'fadeInUp', 'justify' => 'center'],
        ['first' => 'card4', 'next' => 'card4', 'thumb' => 'card4__thumbnail', 'thumb2' => 'card6__thumbnail', 'title' => 'card3__title', 'title2' => 'card3__title', 'line' => 'solidus', 'line2' => 'boss', 'anim' => 'fadeInRight', 'justify' => 'center'],
    ];
    $heroAlign = ['end', 'center', 'start'];
    $heroAnim = ['fadeInDown', 'fadeInUp', 'fadeInDown'];
@endphp
@section('body_class', 'page-home')
@section('mosaic', '1')

@section('top')
      <div class="landing container-fluid">
        <div class="row">
          <div class="col-md-6">
            <div class="d-flex align-items-end left-text">
              <h1 class="landing-text animate__animated animate__backInLeft">{!! nl2br(e(\App\Models\Setting::t('hero_title'))) !!}</h1>
            </div>
            <hr class="solid mt-4 animate__animated animate__backInLeft" />
            <div class="content mt-4 animate__animated animate__backInLeft">
              <p>{!! nl2br(e(\App\Models\Setting::t('hero_text'))) !!}</p>
            </div>

            <div class="disc-sec text-center mt-5 animate__animated animate__backInUp">
              <a href="#hizmetlerimiz">
                <div class="d-sec-content animate__animated animate__shakeY">
                  <h2 class="discover">{{ __('Keşfet') }}</h2>
                  <i class="las la-angle-double-down"></i>
                </div>
              </a>
            </div>
          </div>
          <div class="col responsive">
            <div class="container">
              <div class="row">
                @foreach ($heroVideos->values() as $i => $video)
                <div class="col-md-4 d-flex justify-content-{{ $heroAlign[$i % 3] }} animate__animated animate__{{ $heroAnim[$i % 3] }}">
                  <div class="card1">
                    <figure class="card__thumbnail">
                      <video autoplay loop muted playsinline preload="none">
                        <source src="{{ $video->url }}" type="video/mp4" />
                      </video>
                    </figure>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('content')
    <section class="top-land" id="hizmetlerimiz">
      <div class="container-fluid">
        <div class="header text-center">
          <div class="header-content">
            <h2 class="wow header-text animate__animated animate__fadeIn">{{ __('Neler Yapıyoruz?') }}</h2>
            <hr class="wow snake mt-3 animate__animated animate__fadeInLeft" style="margin: auto" />
          </div>
        </div>

        <div class="categories">
          <div class="row">
            @foreach ($services as $i => $service)
              @php
                $c = $columns[$i % 3];
                $card = $i < 3 ? $c['first'] : $c['next'];
                $thumb = $i < 3 ? $c['thumb'] : $c['thumb2'];
                $color = $service->color ?: '#872828';
              @endphp
              <div class="wow col-md-4 d-flex justify-content-{{ $c['justify'] }} service-card animate__animated animate__{{ $c['anim'] }}">
                <a href="{{ $service->localUrl() }}" aria-label="{{ $service->loc('title') }}">
                  <div class="{{ $card }}">
                    <figure class="{{ $thumb }}">
                      @if ($service->video)
                      <video loop muted playsinline preload="none" data-lazy-video onmouseover="this.play()" onmouseout="this.pause()">
                        <source src="{{ $service->video->url }}{{ $service->video_start ? '#t='.rtrim(rtrim(number_format((float) $service->video_start, 1, '.', ''), '0'), '.') : '' }}" type="video/mp4" />
                      </video>
                      @endif
                    </figure>
                  </div>
                </a>
                <a href="{{ $service->localUrl() }}" class="{{ $i < 3 ? $c['title'] : $c['title2'] }}" tabindex="-1">{!! nl2br(e($service->loc('card_title') ?: $service->loc('title'))) !!}</a>
                <hr class="{{ $i < 3 ? $c['line'] : $c['line2'] }}" style="border-color: {{ $color }}; color: {{ $color }}" />
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>


    @include('legacy.partials.online-sites', ['title' => __('Online Hizmetlerimiz'), 'sectionClass' => 'mid-online'])

    <section class="bot-contact" id="iletisim">
      <div class="contact">
        <div class="container-fluid">
          <div class="header text-center">
            <div class="header-content">
              <h2 class="wow header-text animate__animated animate__fadeIn">{{ __('İletişim') }}</h2>
              <hr class="wow snake mt-3 animate__animated animate__fadeInLeft" style="margin: auto" />
            </div>
          </div>
        </div>
        @include('legacy.partials.contact-block')
      </div>
    </section>
@endsection
