@extends('site.layout')
@section('title', (string) ($page->meta_title ?: $page->title.' | STOA Travel & Organizasyon'))
@section('description', $page->meta_description ?? '')
@section('content')
<section class="page-head mosaic"><div class="wrap">
    <h1>{{ $page->title }}</h1>
    @if ($page->subtitle)<p class="lead">{{ $page->subtitle }}</p>@endif
</div></section>
<div class="wrap narrow section">
    @include('site.partials.blocks', ['blocks' => $page->content ?? []])
</div>
@endsection
