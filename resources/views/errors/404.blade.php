@extends('site.layout')
@section('title', 'Sayfa bulunamadı | STOA Travel')
@section('content')
<section class="page-head mosaic"><div class="wrap">
    <h1>Aradığınız sayfa bulunamadı</h1>
    <p class="lead">Adres değişmiş olabilir. Ana sayfadan devam edebilir veya bize ulaşabilirsiniz.</p>
    <p><a class="btn btn-primary" href="{{ url('/') }}">Ana sayfa</a> <a class="btn btn-light" href="{{ url('iletisim') }}">İletişim</a></p>
</div></section>
@endsection
