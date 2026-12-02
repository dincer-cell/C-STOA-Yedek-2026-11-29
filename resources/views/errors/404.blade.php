@extends('legacy.layout')
@section('title', __('Sayfa bulunamadı'))
@section('top')
      <div class="landing container-fluid">
        <div class="head-section" style="margin-top: 50px">
          <h1 class="header-text">{{ __('Sayfa bulunamadı') }}</h1>
          <hr class="kg" />
        </div>
        <div class="info-section">
          <p class="cont-text mt-4">{{ __('Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.') }}</p>
          <p class="cont-text"><a href="{{ app()->getLocale() === 'en' ? url('en') : url('/') }}" style="color:#872828">{{ __('Ana sayfaya dönün') }}</a> · <a href="{{ app()->getLocale() === 'en' ? url('en/contact') : url('iletisim') }}" style="color:#872828">{{ __('Bizimle iletişime geçin') }}</a></p>
        </div>
      </div>
@endsection
