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
                Toggle::make('is_published')->label('Yayında')->default(true),
            ]),
            Section::make('İçerik bloğu')->description('Metin ve galeri bloklarını istediğiniz sırada ekleyin. İletişim ve Grup Şirketlerimiz sayfalarının bilgileri Site ayarları ve Diğer sitelerimiz menülerinden gelir; buraya eklenen metin onların üstünde görünür.')->schema([
                Builder::make('content')->hiddenLabel()->blocks(self::blocks())->collapsible()->reorderableWithButtons()->addActionLabel('Blok ekle'),
            ]),
            Section::make('SEO')->collapsed()->schema([
                TextInput::make('meta_title')->label('Sayfa başlığı (title)')->maxLength(90),
                Textarea::make('meta_description')->label('Açıklama (description)')->maxLength(180)->rows(3),
            ]),
            Section::make('English')->collapsed()->columns(2)->description('Boş bırakılan İngilizce alanlarda Türkçesi gösterilir.')->schema([
                TextInput::make('en.title')->label('Title'),
                TextInput::make('en.slug')->label('English URL')->prefix('stoatravel.com/en/')->regex('/^[a-z0-9-]+$/'),
                TextInput::make('en.subtitle')->label('Subtitle'),
                TextInput::make('en.meta_title')->label('SEO title')->maxLength(90),
                Textarea::make('en.meta_description')->label('SEO description')->maxLength(180)->rows(2)->columnSpanFull(),
                Builder::make('en.content')->label('Content')->blocks(self::blocks())->collapsible()->reorderableWithButtons()->addActionLabel('Add block')->columnSpanFull(),
            ]),
        ]);
    }

    private static function blocks(): array
    {
        return [
            Block::make('text')->label('Metin')->icon('heroicon-o-bars-3-bottom-left')->schema([
                RichEditor::make('body')->hiddenLabel()->toolbarButtons(['bold', 'italic', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo']),
            ]),
            Block::make('gallery')->label('Galeri')->icon('heroicon-o-photo')->schema([
                TextInput::make('title')->label('Başlık'),
                MediaField::make('media_ids', 'Görseller', 'image', true),
            ]),
        ];
    }
}
