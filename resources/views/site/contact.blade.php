@extends('site.layout')
@section('title', 'İletişim | STOA Travel & Organizasyon')
@section('description', (string) $page->meta_description)
@php $s = \App\Models\Setting::all_(); $tel = preg_replace('/[^0-9+]/', '', $s['phone']); @endphp
@section('content')
<section class="page-head mosaic"><div class="wrap">
    <h1>{{ $page->title }}</h1>
    <p class="lead">{{ $page->subtitle }}</p>
</div></section>
<div class="wrap section contact-grid">
    <div>
        <h2>Ofisimiz</h2>
        <address>{!! nl2br(e($s['address'])) !!}</address>
        <p><a class="btn btn-light" href="tel:{{ $tel }}">{{ $s['phone'] }}</a> <a class="btn btn-light" href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p>
        @if ($s['whatsapp'])<p><a href="https://wa.me/{{ preg_replace('/\D/', '', $s['whatsapp']) }}" rel="noopener">WhatsApp ile yazın</a></p>@endif
        @include('site.partials.blocks', ['blocks' => $page->content ?? []])
        @if ($s['maps_embed'])
            <iframe class="map" src="{{ $s['maps_embed'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="STOA Travel ofis konumu"></iframe>
        @endif
    </div>
    <div>@include('site.partials.quote-form', ['type' => 'genel', 'heading' => 'Mesaj gönderin'])</div>
</div>
@endsection
