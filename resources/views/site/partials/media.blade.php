{{-- $m: MediaItem, $class --}}
@if ($m && $m->isVideo() && ($still ?? false))
    <video class="{{ $class ?? '' }} still" src="{{ $m->url }}#t=1" @if($m->poster_url) poster="{{ $m->poster_url }}" @endif muted playsinline preload="metadata" aria-hidden="true"></video>
@elseif ($m && $m->isVideo())
    <video class="{{ $class ?? '' }}" src="{{ $m->url }}" @if($m->poster_url) poster="{{ $m->poster_url }}" @endif controls preload="metadata" playsinline></video>
@elseif ($m)
    <img class="{{ $class ?? '' }}" src="{{ $m->url }}" alt="{{ $m->alt ?? '' }}" loading="{{ $loading ?? 'lazy' }}" decoding="async">
@else
    <div class="{{ $class ?? '' }} placeholder" role="img" aria-label="Görsel eklenecek"></div>
@endif
