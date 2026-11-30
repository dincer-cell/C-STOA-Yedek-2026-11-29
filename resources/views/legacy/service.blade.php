@extends('legacy.layout')
@section('title', $service->meta_title ?: $service->title.' | STOA Travel & Organizasyon')
@section('description', (string) ($service->meta_description ?: strip_tags(collect($service->sections)->pluck('body')->first() ?? '')))
@section('body_class', 'page-service')
@php
    $sections = array_values($service->sections ?? []);
    $count = count($sections);
    $color = $service->color ?: '#872828';
    $id = fn ($i) => 'v-pills-'.$i.'-'.\Illuminate\Support\Str::slug($sections[$i]['title'] ?? 'bolum');
    $btn = fn ($i) => $count === 1 ? 'btn-custom-3' : ($i === 0 ? 'btn-custom-1' : ($i === $count - 1 ? 'btn-custom-2' : 'btn-custom'));
@endphp

@section('top')
      <div class="landing container-fluid">
        <div class="head-section wow animate__animated animate__fadeInLeft" style="margin-top: 50px">
          <h1 class="header-text">{{ $service->title }}</h1>
          <hr class="kg" style="border-color: {{ $color }}; color: {{ $color }}" />
        </div>
        <div class="info-section">
          <div class="row">
            <div class="col-md-4 mb-2">
              @if ($service->subtitle)
              <h2 class="alt-text mt-2 wow animate__animated animate__fadeInLeft">{{ $service->subtitle }}</h2>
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
