@extends('site.layout')
@section('title', 'Markalarımız | STOA Travel & Organizasyon')
@section('description', (string) $page->meta_description)
@section('content')
<section class="page-head mosaic"><div class="wrap">
    <h1>{{ $page->title }}</h1>
    <p class="lead">{{ $page->subtitle }}</p>
</div></section>
<div class="wrap section">
    @include('site.partials.blocks', ['blocks' => $page->content ?? []])
    <div class="brands">
        @foreach ($brands as $b)
            <a class="brand" href="{{ $b->url }}" rel="noopener">
                @if ($b->logo)<img src="{{ $b->logo->url }}" alt="{{ $b->name }}" loading="lazy">@else<strong>{{ $b->name }}</strong>@endif
                <span class="small muted">{{ $b->description }}</span>
            </a>
        @endforeach
    </div>
</div>
@endsection
