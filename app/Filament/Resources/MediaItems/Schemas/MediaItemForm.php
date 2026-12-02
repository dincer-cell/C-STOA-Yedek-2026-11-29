<?php

namespace App\Filament\Resources\MediaItems\Schemas;

use App\Models\MediaItem;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class MediaItemForm
{
    public static function configure(Schema $schema): Schema
    {
        $disk = config('site.upload_disk');

        return $schema->columns(1)->components([
            Section::make('Dosya')->schema([
                Placeholder::make('preview')->label('Önizleme')
                    ->visible(fn (?MediaItem $record) => (bool) $record)
                    ->content(fn (MediaItem $record) => new HtmlString($record->isVideo()
                        ? '<video src="'.e($record->url).'" controls style="max-height:260px;border-radius:8px"></video>'
                        : '<img src="'.e($record->url).'" style="max-height:260px;border-radius:8px">')),
                Placeholder::make('url')->label('Adres')
                    ->visible(fn (?MediaItem $record) => (bool) $record)
                    ->content(fn (MediaItem $record) => $record->url),
                Select::make('type')->label('Tür')->options(['image' => 'Görsel', 'video' => 'Video', 'document' => 'Belge (PDF)'])->default('image')->required()->live(),
                FileUpload::make('path')->label('Dosya yükle')
                    ->visible(fn (?MediaItem $record) => ! $record)
                    ->required(fn (?MediaItem $record) => ! $record)
                    ->disk($disk)->directory(fn (Get $get) => 'media/'.now()->format('Y/m'))
                    ->acceptedFileTypes(fn (Get $get) => match ($get('type')) {
                        'video' => ['video/mp4', 'video/webm'],
                        'document' => ['application/pdf'],
                        default => ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'],
                    })
                    ->maxSize(fn (Get $get) => $get('type') === 'video' ? 60_000 : 8_000)
                    ->imageEditor()
                    ->helperText('Görseller en fazla 8 MB, videolar 60 MB. Büyük videoları önce sıkıştırın.'),
                FileUpload::make('poster_path')->label('Video kapak görseli')
                    ->visible(fn (Get $get) => $get('type') === 'video')
                    ->disk($disk)->directory('media/posters')->image(),
            ]),
            Section::make('Bilgiler')->columns(2)->schema([
                TextInput::make('title')->label('Başlık'),
                TextInput::make('folder')->label('Klasör')->datalist(fn () => MediaItem::query()->distinct()->pluck('folder')->filter()->all()),
                TextInput::make('alt')->label('Alternatif metin (erişilebilirlik ve SEO)')->columnSpanFull()
                    ->helperText('Görselde ne olduğunu bir cümleyle yazın.'),
                Toggle::make('usage_allowed')->label('Sitede kullanılabilir (hak/izin var)')->default(true),
            ]),
        ]);
    }
}
