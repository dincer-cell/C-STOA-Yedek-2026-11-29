@extends('site.layout')
@section('title', $tour->title.' | STOA Travel')
@section('description', (string) ($tour->meta_description ?: $tour->summary))
@section('og_image', $tour->cover?->url ?? '')
@section('content')
<section class="page-head mosaic">
    <div class="wrap page-head-grid">
        <div>
            <p class="eyebrow"><a href="{{ url('rehber-ve-tur-hizmetleri') }}">Rehber ve Tur Hizmetleri</a></p>
            <h1>{{ $tour->title }}</h1>
            <p class="lead">{{ $tour->summary }}</p>
            <dl class="facts">
                @if ($tour->region)<div><dt>Bölge</dt><dd>{{ $tour->region }}</dd></div>@endif
                @if ($tour->duration)<div><dt>Süre</dt><dd>{{ $tour->duration }}</dd></div>@endif
                @if ($tour->dates)<div><dt>Tarih</dt><dd>{{ $tour->dates }}</dd></div>@endif
                <div><dt>Fiyat</dt><dd>{{ $tour->price ? number_format($tour->price, 0, ',', '.').' '.($tour->currency === 'TRY' ? 'TL' : $tour->currency) : 'Teklif alın' }} <span class="small muted">{{ $tour->price_note }}</span></dd></div>
            </dl>
        </div>
        <div class="head-media">@include('site.partials.media', ['m' => $tour->cover, 'class' => 'rounded', 'loading' => 'eager'])</div>
    </div>
</section>
<div class="wrap narrow section">
    @if ($tour->program)
        <h2>Program</h2>
        <ol class="program">
            @foreach ($tour->program as $d)
                <li><h3>{{ $d['day'] ?? '' }} {{ $d['title'] ?? '' }}</h3><p>{!! nl2br(e($d['body'] ?? '')) !!}</p></li>
            @endforeach
        </ol>
    @endif
    <div class="split">
        @if ($tour->includes)<div><h2>Fiyata dahil</h2><div class="prose">{!! \Mews\Purifier\Facades\Purifier::clean($tour->includes) !!}</div></div>@endif
        @if ($tour->excludes)<div><h2>Fiyata dahil değil</h2><div class="prose">{!! \Mews\Purifier\Facades\Purifier::clean($tour->excludes) !!}</div></div>@endif
    </div>
    @if ($gallery->isNotEmpty())
        <div class="gallery">@foreach ($gallery as $img)<a href="{{ $img->url }}" data-lightbox><img src="{{ $img->url }}" alt="{{ $img->alt ?? $tour->title }}" loading="lazy"></a>@endforeach</div>
    @endif
    @include('site.partials.quote-form', ['type' => 'tur', 'heading' => 'Bu tur için yer ayırtın'])
</div>
@endsection
