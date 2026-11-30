<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->emptyStateHeading('Henüz proje yok')
            ->emptyStateDescription('Kullanım izni olan 3–5 kongreyi ekleyin.')
            ->columns([
                TextColumn::make('title')->label('Etkinlik')->searchable(),
                TextColumn::make('city')->label('Şehir'),
                TextColumn::make('year')->label('Yıl'),
                IconColumn::make('permission_granted')->label('İzin')->boolean(),
                ToggleColumn::make('is_published')->label('Yayında'),
            ])
            ->recordActions([EditAction::make()]);
    }
}
