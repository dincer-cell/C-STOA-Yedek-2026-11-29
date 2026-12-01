<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Filament\Support\MediaField;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Görünen ad')->placeholder('SDS Cyprus')->required(),
            TextInput::make('url')->label('Web adresi')->url(),
            TextInput::make('description')->label('Kartın altındaki yazı'),
            TextInput::make('en.description')->label('Kartın altındaki yazı (İngilizce)'),
            ColorPicker::make('color')->label('Marka rengi')->default('#872828'),
            MediaField::make('logo_media_id', 'Logo', 'image'),
            TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            Toggle::make('is_visible')->label('Sitede göster')->helperText('Ana sayfa, Grup Şirketlerimiz sayfası ve alt bilgide görünür.'),
        ]);
    }
}
