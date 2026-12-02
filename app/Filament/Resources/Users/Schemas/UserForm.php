<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad soyad')->required(),
            TextInput::make('email')->label('E-posta')->email()->required()->unique(ignoreRecord: true),
            Select::make('role')->label('Rol')->options(['admin' => 'Yönetici', 'editor' => 'Editör'])->default('editor')->required()
                ->helperText('Editör içerik girer; kullanıcılar, ayarlar ve yönlendirmeler yalnız yöneticidedir.'),
            TextInput::make('password')->label('Şifre')->password()->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->minLength(10)->helperText('Değiştirmek istemiyorsanız boş bırakın.'),
        ]);
    }
}
