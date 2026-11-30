@foreach ($blocks as $block)
    @php $d = $block['data'] ?? []; @endphp
    @switch($block['type'])
        @case('text')
            <div class="prose">{!! \Mews\Purifier\Facades\Purifier::clean($d['body'] ?? '') !!}</div>
            @break
        @case('gallery')
            @if (!empty($d['title']))<h2>{{ $d['title'] }}</h2>@endif
            <div class="gallery">@foreach (\App\Models\Page::mediaList($d['media_ids'] ?? []) as $img)<a href="{{ $img->url }}" data-lightbox><img src="{{ $img->url }}" alt="{{ $img->alt ?? '' }}" loading="lazy"></a>@endforeach</div>
            @break
        @case('video')
            @include('site.partials.media', ['m' => \App\Models\MediaItem::find($d['media_id'] ?? null), 'class' => 'rounded'])
            @if (!empty($d['caption']))<p class="small muted">{{ $d['caption'] }}</p>@endif
            @break
        @case('button')
            <p><a class="btn btn-primary" href="{{ $d['url'] ?? '#' }}">{{ $d['label'] ?? '' }}</a></p>
            @break
    @endswitch
@endforeach
