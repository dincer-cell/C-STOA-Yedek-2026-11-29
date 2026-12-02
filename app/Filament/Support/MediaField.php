<?php

namespace App\Filament\Support;

use App\Models\MediaItem;
use Filament\Forms\Components\Select;

class MediaField
{
    /** Medya kütüphanesinden tek veya çok seçim. */
    public static function make(string $name, string $label, ?string $type = null, bool $multiple = false): Select
    {
        $query = fn () => MediaItem::query()->when($type, fn ($q) => $q->where('type', $type));

        return Select::make($name)
            ->label($label)
            ->multiple($multiple)
            ->searchable()
            ->preload()
            ->options(fn () => $query()->orderBy('folder')->orderBy('id')->get()->mapWithKeys(fn ($m) => [$m->id => $m->label])->all())
            ->getOptionLabelUsing(fn ($value) => MediaItem::find($value)?->label)
            ->helperText($multiple ? 'Medya kütüphanesinden seçin; sıra burada göründüğü gibidir.' : 'Medya kütüphanesinden seçin. Yeni dosyayı önce Medya menüsünden yükleyin.');
    }
}
