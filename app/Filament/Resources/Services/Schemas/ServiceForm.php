<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\MediaField;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make()->tabs([
                Tab::make('Genel')->schema([
                    TextInput::make('title')->label('Başlık')->required()->maxLength(120),
                    TextInput::make('slug')->label('Adres (URL)')->prefix('stoatravel.com/')->required()->unique(ignoreRecord: true)
                        ->helperText('Mevcut adresleri değiştirmeyin; değiştirirseniz Yönlendirmeler menüsünden 301 ekleyin.'),
                    TextInput::make('subtitle')->label('Sol menünün üstündeki yazı')->placeholder('Sizler için Verdiğimiz ... Hizmetleri'),
                    Textarea::make('card_title')->label('Ana sayfa kartındaki başlık')->rows(2)->helperText('İki satır yazabilirsiniz. Boş bırakılırsa sayfa başlığı kullanılır.'),
                    ColorPicker::make('color')->label('Başlık çizgisi rengi')->default('#872828'),
                    TextInput::make('sort')->label('Ana sayfadaki sıra')->numeric()->default(0),
                    Toggle::make('is_published')->label('Yayında'),
                ])->columns(2),
                Tab::make('Bölümler')->schema([
                    Repeater::make('sections')->label('Sol menüdeki başlıklar ve içerikleri')
                        ->schema([
                            TextInput::make('title')->label('Bölüm başlığı')->required(),
                            RichEditor::make('body')->label('Metin')->toolbarButtons(['bold', 'italic', 'link', 'h3', 'bulletList', 'orderedList', 'undo', 'redo']),
                            MediaField::make('media_ids', 'Galeri görselleri', 'image', true),
                        ])
                        ->collapsible()->collapsed()->reorderableWithButtons()
                        ->itemLabel(fn (array $state) => $state['title'] ?? 'Yeni bölüm')
                        ->addActionLabel('Bölüm ekle'),
                ]),
                Tab::make('Ana sayfa videosu')->schema([
                    MediaField::make('video_media_id', 'Kart videosu (üzerine gelince oynar)', 'video'),
                    TextInput::make('video_start')->label('Videonun ilk karesi (saniye)')->numeric()->step(0.1)
                        ->helperText('Video durağanken görünen kare. Boş bırakılırsa ilk kare.'),
                ]),
                Tab::make('SEO')->schema([
                    TextInput::make('meta_title')->label('Sayfa başlığı (title)')->maxLength(70),
                    Textarea::make('meta_description')->label('Açıklama (description)')->maxLength(160)->rows(3),
                ]),
            ])->persistTabInQueryString(),
        ]);
    }
}
