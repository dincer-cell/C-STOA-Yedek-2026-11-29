@extends('legacy.layout')
@section('title', $page->loc('meta_title') ?: $page->loc('title').' | '.(app()->getLocale() === 'en' ? 'STOA Travel & Organization' : 'STOA Travel & Organizasyon'))
@section('description', (string) $page->loc('meta_description'))
@section('body_class', 'page-'.$page->slug)

@section('top')
      <div class="landing container-fluid">
        <div class="head-section wow animate__animated animate__fadeInLeft" style="margin-top: 50px">
          <h1 class="header-text">{{ $page->loc('title') }}</h1>
          <hr class="{{ $line ?? 'kg' }}" />
        </div>
        <div class="info-section">
          @include('legacy.partials.blocks', ['blocks' => $page->loc('content') ?? []])
          @yield('page_extra')
        </div>
      </div>
@endsection
