@extends('site.layout')
@section('title', $service->meta_title ?: $service->title.' | STOA Travel & Organizasyon')
@section('description', (string) ($service->meta_description ?: $service->excerpt))
@section('og_image', $service->cover?->url ?? '')
@section('content')
<section class="page-head mosaic">
    <div class="wrap page-head-grid">
        <div>
            <p class="eyebrow">{{ \App\Models\Service::GROUPS[$service->menu_group] ?? '' }}</p>
            <h1>{{ $service->title }}</h1>
            @if ($service->excerpt)<p class="lead">{{ $service->excerpt }}</p>@endif
            @if ($service->quote_type)<a class="btn btn-primary" href="#teklif">Teklif alın</a>@endif
        </div>
        @if ($service->video || $service->cover)
            <div class="head-media">@include('site.partials.media', ['m' => $service->video ?? $service->cover, 'class' => 'rounded'])</div>
        @endif
    </div>
</section>

@php $grouped = collect($service->sections)->groupBy(fn ($s) => $s['group'] ?? ''); @endphp
<div class="wrap service-layout">
    <nav class="toc" aria-label="Bu sayfada">
        <p class="toc-h">Bu sayfada</p>
        <ul class="plain">
            @foreach ($service->sections as $i => $sec)
                <li><a href="#b{{ $i }}">{{ $sec['title'] }}</a></li>
            @endforeach
            @if ($service->quote_type)<li><a href="#teklif"><strong>Teklif alın</strong></a></li>@endif
        </ul>
    </nav>
    <div class="service-body">
        @php $i = 0; @endphp
        @foreach ($grouped as $group => $sections)
            @if ($group)<h2 class="group-title">{{ $group }}</h2>@endif
            @foreach ($sections as $sec)
                <section class="svc-section" id="b{{ $i++ }}">
                    <h2 class="sec-title">{{ $sec['title'] }}</h2>
                    <div class="prose">{!! \Mews\Purifier\Facades\Purifier::clean($sec['body'] ?? '') !!}</div>
                    @php $imgs = collect($sec['media_ids'] ?? [])->map(fn ($id) => $media->get($id))->filter(); @endphp
                    @if ($imgs->isNotEmpty())
                        <div class="gallery">
                            @foreach ($imgs as $img)
                                <a href="{{ $img->url }}" data-lightbox><img src="{{ $img->url }}" alt="{{ $img->alt ?? $sec['title'] }}" loading="lazy" decoding="async"></a>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endforeach
        @endforeach

        @if ($tours->isNotEmpty())
            <h2 class="group-title">Güncel turlar</h2>
            <div class="cards">@foreach ($tours as $t) @include('site.partials.tour-card', ['t' => $t]) @endforeach</div>
        @endif

        @if ($service->quote_type)
            @include('site.partials.quote-form', ['type' => $service->quote_type, 'heading' => $service->title.' için teklif alın'])
        @endif

        @if ($related->isNotEmpty())
            <aside class="related">
                <h2 class="footer-h">İlgili hizmetler</h2>
                <ul class="plain inline">@foreach ($related as $r)<li><a href="{{ url($r->slug) }}">{{ $r->title }}</a></li>@endforeach</ul>
            </aside>
        @endif
    </div>
</div>
@endsection
