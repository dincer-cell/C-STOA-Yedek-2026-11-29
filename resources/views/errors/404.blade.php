@extends('legacy.layout')
@section('title', 'Sayfa bulunamadı | STOA Travel & Organizasyon')
@section('top')
      <div class="landing container-fluid">
        <div class="head-section" style="margin-top: 50px">
          <h1 class="header-text">Sayfa bulunamadı</h1>
          <hr class="kg" />
        </div>
        <div class="info-section">
          <p class="cont-text mt-4">Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.</p>
          <p class="cont-text"><a href="{{ url('/') }}" style="color:#872828">Ana sayfaya dönün</a> veya <a href="{{ url('iletisim') }}" style="color:#872828">bizimle iletişime geçin</a>.</p>
        </div>
      </div>
@endsection
