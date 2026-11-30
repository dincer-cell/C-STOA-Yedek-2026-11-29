<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Filament\Support\MediaField;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Proje')->columns(2)->schema([
                TextInput::make('title')->label('Etkinlik adı')->required(),
                TextInput::make('city')->label('Şehir'),
                TextInput::make('year')->label('Yıl')->numeric()->minValue(2000)->maxValue(2100),
                TextInput::make('role')->label('STOA’nın rolü')->placeholder('Kayıt, transfer ve teknik prodüksiyon'),
                Textarea::make('description')->label('Kısa açıklama')->rows(3)->columnSpanFull(),
                TextInput::make('attendees')->label('Katılımcı sayısı')->numeric(),
                Toggle::make('attendees_verified')->label('Katılımcı sayısı doğrulandı')->helperText('Doğrulanmamışsa sitede gösterilmez.'),
            ]),
            Section::make('Görseller')->schema([
                MediaField::make('cover_media_id', 'Kapak', 'image'),
                MediaField::make('gallery', 'Galeri', 'image', true),
            ]),
            Section::make('Yayın')->columns(3)->schema([
                Toggle::make('permission_granted')->label('İsim/logo/fotoğraf kullanım izni var')->helperText('İzin yoksa proje sitede görünmez.'),
                Toggle::make('is_published')->label('Yayında'),
                TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            ]),
        ]);
    }
}
