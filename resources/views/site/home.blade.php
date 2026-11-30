@extends('site.layout')
@section('title', 'STOA Travel & Organizasyon | Kongre, organizasyon ve seyahat – Gaziantep, Hatay')
@php $s = \App\Models\Setting::all_(); @endphp
@section('content')
<section class="hero">
    @include('site.partials.media', ['m' => $hero, 'class' => 'hero-media', 'loading' => 'eager'])
    <div class="hero-shade"></div>
    <div class="wrap hero-text">
        <p class="eyebrow">Gaziantep · Hatay · Adana · Mersin</p>
        <h1>{{ $s['hero_title'] }}</h1>
        <p class="lead">{{ $s['hero_text'] }}</p>
        <div class="actions">
            <a class="btn btn-primary" href="{{ url('kongre-hizmetleri') }}#teklif">Kongre teklifi alın</a>
            <a class="btn btn-light" href="#seyahat">Seyahat planlayın</a>
        </div>
    </div>
</section>

<section class="entries wrap" aria-label="Ana hizmet alanları">
    <a class="entry" href="{{ url('kongre-hizmetleri') }}">
        <span class="entry-kicker">Kurumsal</span>
        <h2>Kongre ve Organizasyon</h2>
        <p>Planlama ve kayıttan teknik prodüksiyona, karşılamadan yan etkinliklere kadar tek ekip.</p>
        <span class="more">Hizmetleri inceleyin →</span>
    </a>
    <a class="entry" href="#seyahat">
        <span class="entry-kicker">Bireysel ve grup</span>
        <h2>Seyahat ve Tatil</h2>
        <p>Kültür turları, otel, vize ve uçak bileti için IATA acente STOA Travel.</p>
        <span class="more">Seçenekleri görün →</span>
    </a>
</section>

@if ($kongre)
<section class="band mosaic">
    <div class="wrap">
        <div class="section-head">
            <h2>Kongreniz için ihtiyaç duyduğunuz her şey</h2>
            <p class="muted">16 hizmet, dört başlıkta. Hepsi bölgede, yerel ekip ve ekipmanla.</p>
        </div>
        <div class="groups">
            @foreach (collect($kongre->sections)->groupBy('group') as $group => $items)
                <div class="group-card">
                    <h3>{{ $group }}</h3>
                    <ul class="plain">@foreach ($items as $it)<li>{{ $it['title'] }}</li>@endforeach</ul>
                </div>
            @endforeach
        </div>
        <p><a class="btn btn-primary" href="{{ url('kongre-hizmetleri') }}">Kongre hizmetleri</a></p>
    </div>
</section>
@endif

@if ($projects->isNotEmpty())
<section class="wrap section">
    <div class="section-head"><h2>Seçili projeler</h2></div>
    <div class="cards">
        @foreach ($projects as $p)
            <article class="card">
                @include('site.partials.media', ['m' => $p->cover, 'class' => 'card-img'])
                <div class="card-body">
                    <h3>{{ $p->title }}</h3>
                    <p class="muted">{{ collect([$p->city, $p->year])->filter()->implode(' · ') }}</p>
                    @if ($p->role)<p>{{ $p->role }}</p>@endif
                    @if ($p->attendees && $p->attendees_verified)<p class="small">{{ number_format($p->attendees, 0, ',', '.') }} katılımcı</p>@endif
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

<section class="wrap section" id="seyahat">
    <div class="section-head">
        <h2>Seyahat ve tatil</h2>
        <p class="muted">Tur, otel, vize ve uçuş için size uygun seçeneği birlikte planlayalım.</p>
    </div>
    <div class="cards">
        @foreach (($groups['seyahat'] ?? collect()) as $svc)
            <a class="card" href="{{ url($svc->slug) }}">
                @include('site.partials.media', ['m' => $svc->cover ?? $svc->video, 'class' => 'card-img', 'still' => true])
                <div class="card-body"><h3>{{ $svc->title }}</h3><p>{{ $svc->excerpt }}</p></div>
            </a>
        @endforeach
    </div>
    @if ($tours->isNotEmpty())
        <h3 class="sub-head">Öne çıkan turlar</h3>
        <div class="cards">@foreach ($tours as $t) @include('site.partials.tour-card', ['t' => $t]) @endforeach</div>
    @endif
</section>

<section class="band">
    <div class="wrap split">
        <div>
            <h2>Transfer ve araç</h2>
            <p>Kongre ve kurumsal gruplar için D2 belgeli otobüs, midibüs, VIP ve binek araçlarla tahsis ve transfer.</p>
            <p><a class="btn btn-primary" href="{{ url('transfer-hizmetleri') }}">Grup transferi teklifi</a></p>
        </div>
        <div>
            <h3>Havalimanı transferi</h3>
            <p>Şehir bazlı online rezervasyon için transfer sitelerimizi kullanın.</p>
            <ul class="plain links">
                <li><a href="https://gotransfertr.com/" rel="noopener">GoTransferTR ↗</a></li>
                @foreach ($brands->where('name', 'VisitHTY') as $b)<li><a href="{{ $b->url }}" rel="noopener">{{ $b->name }} – Hatay ↗</a></li>@endforeach
            </ul>
        </div>
    </div>
</section>

@if ($brands->where('name', '!=', 'GoTransferTR')->isNotEmpty())
<section class="wrap section">
    <div class="section-head"><h2>Markalarımız</h2></div>
    <div class="brands">
        @foreach ($brands as $b)
            <a class="brand" href="{{ $b->url }}" rel="noopener">
                @if ($b->logo)<img src="{{ $b->logo->url }}" alt="{{ $b->name }}" loading="lazy">@else<strong>{{ $b->name }}</strong>@endif
                <span class="small muted">{{ $b->description }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="wrap section">
    @include('site.partials.quote-form', ['type' => 'genel', 'heading' => 'Bize ulaşın', 'intro' => 'Etkinliğinizi veya seyahatinizi kısaca anlatın, size dönelim.'])
</section>
@endsection
