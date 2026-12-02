@foreach ($blocks as $block)
  @php $d = $block['data'] ?? []; @endphp
  @if (($block['type'] ?? null) === 'text' && ! empty($d['body']))
    <div class="cont-body page-text">{!! clean($d['body']) !!}</div>
  @elseif (($block['type'] ?? null) === 'gallery')
    @php $imgs = \App\Models\Page::mediaList($d['media_ids'] ?? []); @endphp
    @if (! empty($d['title']))<h2 class="cont-head-text mt-4">{{ $d['title'] }}</h2><hr />@endif
    <div class="masonry mt-4">
      @foreach ($imgs as $img)
        <a href="{{ $img->url }}" data-lightbox="galeri-{{ $loop->parent->index }}">
          <div class="mItem"><img src="{{ $img->url }}" alt="{{ $img->alt ?: ($d['title'] ?? '') }}" loading="lazy" /></div>
        </a>
      @endforeach
    </div>
  @endif
@endforeach
