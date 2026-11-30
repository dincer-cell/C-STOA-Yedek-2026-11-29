<?php

namespace App\Filament\Resources\Redirects\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RedirectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('from_path')->label('Eski adres')->placeholder('/eski-sayfa')->required()->unique(ignoreRecord: true),
            TextInput::make('to_path')->label('Yeni adres')->placeholder('/yeni-sayfa')->required(),
            Select::make('status_code')->label('Tür')->options([301 => '301 Kalıcı', 302 => '302 Geçici'])->default(301),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }
}
