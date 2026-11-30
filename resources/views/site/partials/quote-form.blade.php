@php
    $type = $type ?? 'genel';
    $fields = \App\Http\Controllers\QuoteController::FIELDS[$type] ?? [];
    $kvkk = \App\Models\Setting::get_('kvkk_text');
@endphp
<section class="quote" id="teklif" aria-labelledby="teklif-baslik">
    <h2 id="teklif-baslik">{{ $heading ?? 'Teklif alın' }}</h2>
    <p class="muted">{{ $intro ?? 'Formu doldurun, aynı iş günü içinde size dönelim.' }}</p>
    @if (session('quote_sent'))
        <div class="notice success" role="status">Talebiniz bize ulaştı. En kısa sürede sizi arayacağız.</div>
    @else
    @if ($errors->any())
        <div class="notice error" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('quote.store') }}#teklif" class="form-grid">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="hp" aria-hidden="true"><label>Web sitesi <input name="website" tabindex="-1" autocomplete="off"></label></div>
        @foreach ($fields as $key => $label)
            <label>{{ $label }}
                @if ($key === 'hizmetler' || $key === 'etkinlik_turu')
                    <input name="details[{{ $key }}]" value="{{ old('details.'.$key) }}" placeholder="{{ $key === 'hizmetler' ? 'Kayıt, transfer, teknik ekipman…' : 'Kongre, toplantı, lansman…' }}">
                @elseif (in_array($key, ['tarih', 'giris', 'cikis']))
                    <input name="details[{{ $key }}]" value="{{ old('details.'.$key) }}" placeholder="gg.aa.yyyy">
                @elseif ($key === 'kisi_sayisi')
                    <input name="details[{{ $key }}]" value="{{ old('details.'.$key) }}" inputmode="numeric">
                @else
                    <input name="details[{{ $key }}]" value="{{ old('details.'.$key) }}">
                @endif
            </label>
        @endforeach
        <label>Ad soyad *<input name="name" required value="{{ old('name') }}" autocomplete="name"></label>
        <label>Kurum<input name="company" value="{{ old('company') }}" autocomplete="organization"></label>
        <label>Telefon<input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"></label>
        <label>E-posta<input name="email" type="email" value="{{ old('email') }}" autocomplete="email"></label>
        <label class="full">Mesajınız<textarea name="message" rows="4">{{ old('message') }}</textarea></label>
        <label class="full check"><input type="checkbox" name="kvkk" value="1" required @checked(old('kvkk'))> <span>{{ $kvkk }} Okudum, onaylıyorum.</span></label>
        <div class="full"><button class="btn btn-primary" type="submit">Gönder</button> <span class="muted small">Telefon veya e-postadan en az biri yeterli.</span></div>
    </form>
    @endif
</section>
