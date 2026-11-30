<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Filament\Support\MediaField;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Marka')->required(),
            TextInput::make('url')->label('Web adresi')->url(),
            TextInput::make('description')->label('Kısa açıklama')->columnSpanFull(),
            MediaField::make('logo_media_id', 'Logo', 'image'),
            TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            Toggle::make('is_visible')->label('Sitede göster')->helperText('Site çalışmıyorsa kapalı tutun.'),
        ]);
    }
}
