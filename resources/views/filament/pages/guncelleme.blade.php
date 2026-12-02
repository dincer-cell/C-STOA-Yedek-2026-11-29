<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">Kurulu sürüm: {{ $surum }}</x-slot>
        <x-slot name="description">Size gönderilen güncelleme paketini buradan yükleyip uygulayabilirsiniz. Uygulamadan önce mevcut dosyaların yedeği otomatik alınır.</x-slot>

        <form wire:submit="uygula" class="space-y-6">
            {{ $this->form }}
            <div>
                <x-filament::button type="submit" icon="heroicon-o-arrow-up-tray" wire:loading.attr="disabled" wire:target="uygula">
                    <span wire:loading.remove wire:target="uygula">Güncellemeyi uygula</span>
                    <span wire:loading wire:target="uygula">Uygulanıyor, lütfen bekleyin…</span>
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>

    @if ($kayit)
        <x-filament::section :icon="$hata ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-check-circle'" :icon-color="$hata ? 'danger' : 'success'">
            <x-slot name="heading">{{ $hata ? 'Sorun var' : 'Son işlem' }}</x-slot>
            <pre style="white-space: pre-wrap; font-size: .85rem; line-height: 1.5">{{ implode("\n", $kayit) }}</pre>
        </x-filament::section>
    @endif

    <x-filament::section collapsible :collapsed="empty($yedekler)">
        <x-slot name="heading">Yedekler</x-slot>
        <x-slot name="description">Her güncellemeden önce değişen dosyalar burada saklanır. Bir sorun olursa önceki hâle dönebilirsiniz.</x-slot>
        @forelse ($yedekler as $y)
            <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:.5rem 0; border-bottom:1px solid rgba(0,0,0,.06)">
                <div>
                    <div style="font-weight:500">{{ $y['ad'] }}</div>
                    <div style="font-size:.8rem; opacity:.7">{{ \Illuminate\Support\Carbon::createFromTimestamp($y['tarih'])->timezone('Europe/Istanbul')->format('d.m.Y H:i') }} · {{ number_format(max(1, $y['boyut'] / 1024), 0, ',', '.') }} KB</div>
                </div>
                {{ ($this->geriAlAction)(['ad' => $y['ad']]) }}
            </div>
        @empty
            <p style="opacity:.7">Henüz yedek yok.</p>
        @endforelse
    </x-filament::section>

    <x-filament-actions::modals />
</x-filament-panels::page>
