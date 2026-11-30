<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\MediaField;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Sayfa')->columns(2)->schema([
                TextInput::make('title')->label('Başlık')->required(),
                TextInput::make('slug')->label('Adres (URL)')->prefix('stoatravel.com/')->required()->unique(ignoreRecord: true),
                TextInput::make('subtitle')->label('Alt başlık')->columnSpanFull(),
                MediaField::make('cover_media_id', 'Kapak görseli', 'image'),
                Toggle::make('is_published')->label('Yayında')->default(true),
            ]),
            Section::make('İçerik bloğu')->description('Metin, galeri, video ve buton bloklarını istediğiniz sırada ekleyin.')->schema([
                Builder::make('content')->hiddenLabel()->blocks([
                    Block::make('text')->label('Metin')->icon('heroicon-o-bars-3-bottom-left')->schema([
                        RichEditor::make('body')->hiddenLabel()->toolbarButtons(['bold', 'italic', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo']),
                    ]),
                    Block::make('gallery')->label('Galeri')->icon('heroicon-o-photo')->schema([
                        TextInput::make('title')->label('Başlık'),
                        MediaField::make('media_ids', 'Görseller', 'image', true),
                    ]),
                    Block::make('video')->label('Video')->icon('heroicon-o-play')->schema([
                        MediaField::make('media_id', 'Video', 'video'),
                        TextInput::make('caption')->label('Açıklama'),
                    ]),
                    Block::make('button')->label('Buton')->icon('heroicon-o-cursor-arrow-rays')->schema([
                        TextInput::make('label')->label('Yazı')->required(),
                        TextInput::make('url')->label('Bağlantı')->required(),
                    ])->columns(2),
                ])->collapsible()->reorderableWithButtons()->addActionLabel('Blok ekle'),
            ]),
            Section::make('SEO')->collapsed()->schema([
                TextInput::make('meta_title')->label('Sayfa başlığı (title)')->maxLength(70),
                Textarea::make('meta_description')->label('Açıklama (description)')->maxLength(160)->rows(3),
            ]),
        ]);
    }
}
