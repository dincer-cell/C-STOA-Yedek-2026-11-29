@extends('legacy.layout')
@php
    $sections = array_values($service->localizedSections());
    $site = app()->getLocale() === 'en' ? 'STOA Travel & Organization' : 'STOA Travel & Organizasyon';
    $firstImage = collect($sections)->pluck('media_ids')->flatten()->map(fn ($id) => $media[$id] ?? null)->filter()->first();
@endphp
@section('title', $service->loc('meta_title') ?: $service->loc('title').' | '.$site)
@section('description', (string) ($service->loc('meta_description') ?: ($sections[0]['body'] ?? '')))
@section('body_class', 'page-service')
@if ($firstImage)
@section('og_image', $firstImage->url)
@endif
@section('jsonld')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => $site, 'item' => app()->getLocale() === 'en' ? url('en') : url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $service->loc('title'), 'item' => $service->localUrl()],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Service',
        'name' => $service->loc('title'), 'serviceType' => $service->loc('title'),
        'provider' => ['@id' => 'https://'.config('site.canonical_host').'/#organization'],
        'areaServed' => ['Hatay', 'Gaziantep', 'Adana', 'Mersin'],
        'url' => $service->localUrl(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
@php
    $count = count($sections);
    $color = $service->color ?: '#872828';
    $id = fn ($i) => 'v-pills-'.$i.'-'.\Illuminate\Support\Str::slug($sections[$i]['title'] ?? 'bolum');
    $btn = fn ($i) => $count === 1 ? 'btn-custom-3' : ($i === 0 ? 'btn-custom-1' : ($i === $count - 1 ? 'btn-custom-2' : 'btn-custom'));
@endphp

@section('top')
      <div class="landing container-fluid">
        <div class="head-section wow animate__animated animate__fadeInLeft" style="margin-top: 50px">
          <h1 class="header-text">{{ $service->loc('title') }}</h1>
          <hr class="kg" style="border-color: {{ $color }}; color: {{ $color }}" />
        </div>
        <div class="info-section">
          <div class="row">
            <div class="col-md-4 mb-2">
              @if ($service->loc('subtitle'))
              <h2 class="alt-text mt-2 wow animate__animated animate__fadeInLeft">{{ $service->loc('subtitle') }}</h2>
              @endif

              <div class="side-menu nav flex-column nav-pills me-3 mt-3 wow animate__animated animate__fadeInLeft"
                id="v-pills-tab" role="tablist" aria-orientation="vertical">
                @foreach ($sections as $i => $section)
                <button class="btn {{ $btn($i) }} {{ $i === 0 ? 'active' : '' }}" id="{{ $id($i) }}-tab" data-bs-toggle="pill"
                  data-bs-target="#{{ $id($i) }}" type="button" role="tab" aria-controls="{{ $id($i) }}"
                  aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $section['title'] }}</button>
                @endforeach
              </div>
            </div>

            <div class="col-md-8">
              <div class="tab-content mt-5" id="v-pills-tabContent">
                @foreach ($sections as $i => $section)
                <div class="tab-pane animate__animated animate__fadeInRight {{ $i === 0 ? 'show active' : '' }}"
                  id="{{ $id($i) }}" role="tabpanel" aria-labelledby="{{ $id($i) }}-tab" tabindex="0">
                  <h2 class="cont-head-text">{{ $section['title'] }}</h2>
                  <hr />
                  <div class="cont-body">{!! clean($section['body'] ?? '') !!}</div>

                  @php $images = collect($section['media_ids'] ?? [])->map(fn ($mid) => $media[$mid] ?? null)->filter(); @endphp
                  <div class="masonry mt-4">
                    @foreach ($images as $img)
                    <a href="{{ $img->url }}" data-lightbox="bolum-{{ $i }}" @if ($img->alt) data-title="{{ $img->alt }}" @endif>
                      <div class="mItem">
                        <img src="{{ $img->url }}" alt="{{ $img->alt ?: $section['title'] }}" loading="lazy" />
                      </div>
                    </a>
                    @endforeach
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
@endsection
