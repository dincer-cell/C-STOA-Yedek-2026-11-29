@extends('legacy.layout')
@section('title', $page->meta_title ?: $page->title.' | STOA Travel & Organizasyon')
@section('description', (string) $page->meta_description)
@section('body_class', 'page-'.$page->slug)

@section('top')
      <div class="landing container-fluid">
        <div class="head-section wow animate__animated animate__fadeInLeft" style="margin-top: 50px">
          <h1 class="header-text">{{ $page->title }}</h1>
          <hr class="{{ $line ?? 'kg' }}" />
        </div>
        <div class="info-section">
          @include('legacy.partials.blocks', ['blocks' => $page->content ?? []])
          @yield('page_extra')
        </div>
      </div>
@endsection
