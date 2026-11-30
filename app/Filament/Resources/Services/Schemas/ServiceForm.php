<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\MediaField;
use App\Models\QuoteRequest;
use App\Models\Service;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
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
                    TextInput::make('subtitle')->label('Alt başlık'),
                    Textarea::make('excerpt')->label('Kısa açıklama (kartlarda görünür)')->rows(3),
                    Select::make('menu_group')->label('Menü grubu')->options(Service::GROUPS)->required(),
                    Select::make('quote_type')->label('Teklif formu')->options(QuoteRequest::TYPES)->placeholder('Form gösterme'),
                    TextInput::make('sort')->label('Sıra')->numeric()->default(0),
                    Toggle::make('is_published')->label('Yayında'),
                ])->columns(2),
                Tab::make('Bölümler')->schema([
                    Repeater::make('sections')->label('Hizmet bölümleri')
                        ->schema([
                            TextInput::make('group')->label('Grup (isteğe bağlı)')->placeholder('Teknik prodüksiyon')
                                ->helperText('Aynı grup adını yazdığınız bölümler sitede bir arada gösterilir.'),
                            TextInput::make('title')->label('Bölüm başlığı')->required(),
                            RichEditor::make('body')->label('Metin')->toolbarButtons(['bold', 'italic', 'link', 'h3', 'bulletList', 'orderedList', 'undo', 'redo']),
                            MediaField::make('media_ids', 'Galeri görselleri', 'image', true),
                        ])
                        ->collapsible()->collapsed()->reorderableWithButtons()
                        ->itemLabel(fn (array $state) => $state['title'] ?? 'Yeni bölüm')
                        ->addActionLabel('Bölüm ekle'),
                ]),
                Tab::make('Medya')->schema([
                    MediaField::make('cover_media_id', 'Kapak görseli', 'image'),
                    MediaField::make('video_media_id', 'Video (tıklayınca oynar)', 'video'),
                ]),
                Tab::make('SEO')->schema([
                    TextInput::make('meta_title')->label('Sayfa başlığı (title)')->maxLength(70),
                    Textarea::make('meta_description')->label('Açıklama (description)')->maxLength(160)->rows(3),
                ]),
            ])->persistTabInQueryString(),
        ]);
    }
}
