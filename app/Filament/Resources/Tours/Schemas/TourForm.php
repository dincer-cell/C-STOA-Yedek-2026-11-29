<?php

namespace App\Filament\Resources\Tours\Schemas;

use App\Filament\Support\MediaField;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make()->tabs([
                Tab::make('Genel')->columns(2)->schema([
                    TextInput::make('title')->label('Tur adı')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn (?string $state, Set $set, ?string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    TextInput::make('slug')->label('Adres')->prefix('/rehber-ve-tur-hizmetleri/')->required()->unique(ignoreRecord: true),
                    TextInput::make('region')->label('Bölge'),
                    TextInput::make('duration')->label('Süre')->placeholder('3 gece 4 gün'),
                    TextInput::make('dates')->label('Tarihler')->placeholder('Her cuma / 12–15 Mayıs'),
                    TextInput::make('price')->label('Fiyat')->numeric()->helperText('Boş bırakılırsa "Teklif alın" gösterilir.'),
                    Select::make('currency')->label('Para birimi')->options(['TRY' => 'TL', 'EUR' => 'EUR', 'USD' => 'USD'])->default('TRY'),
                    TextInput::make('price_note')->label('Fiyat notu')->placeholder('Kişi başı, iki kişilik odada'),
                    Textarea::make('summary')->label('Kısa tanıtım')->rows(3)->columnSpanFull(),
                    Toggle::make('is_featured')->label('Ana sayfada öne çıkar'),
                    Toggle::make('is_published')->label('Yayında'),
                ]),
                Tab::make('Program')->schema([
                    Repeater::make('program')->label('Gün gün program')->schema([
                        TextInput::make('day')->label('Gün')->placeholder('1. Gün'),
                        TextInput::make('title')->label('Başlık'),
                        Textarea::make('body')->label('Açıklama')->rows(3)->columnSpanFull(),
                    ])->columns(2)->collapsible()->reorderableWithButtons()
                        ->itemLabel(fn (array $state) => trim(($state['day'] ?? '').' '.($state['title'] ?? '')) ?: null)
                        ->addActionLabel('Gün ekle'),
                    RichEditor::make('includes')->label('Fiyata dahil')->toolbarButtons(['bold', 'bulletList', 'undo', 'redo']),
                    RichEditor::make('excludes')->label('Fiyata dahil değil')->toolbarButtons(['bold', 'bulletList', 'undo', 'redo']),
                ]),
                Tab::make('Görseller')->schema([
                    MediaField::make('cover_media_id', 'Kapak görseli', 'image'),
                    MediaField::make('gallery', 'Galeri', 'image', true),
                ]),
                Tab::make('SEO')->schema([
                    Textarea::make('meta_description')->label('Açıklama (description)')->maxLength(160)->rows(3),
                    TextInput::make('sort')->label('Sıra')->numeric()->default(0),
                ]),
            ])->persistTabInQueryString(),
        ]);
    }
}
