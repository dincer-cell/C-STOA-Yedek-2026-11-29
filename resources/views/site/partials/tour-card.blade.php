<a class="card" href="{{ route('tour', $t) }}">
    @include('site.partials.media', ['m' => $t->cover, 'class' => 'card-img'])
    <div class="card-body">
        <h3>{{ $t->title }}</h3>
        <p class="muted">{{ collect([$t->region, $t->duration])->filter()->implode(' · ') }}</p>
        <p class="price">{{ $t->price ? number_format($t->price, 0, ',', '.').' '.($t->currency === 'TRY' ? 'TL' : $t->currency) : 'Teklif alın' }}</p>
    </div>
</a>
