<?php

namespace App\Filament\Resources\Brands\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('sort')->label('Sıra')->sortable(),
                TextColumn::make('name')->label('Site')->searchable(),
                TextColumn::make('url')->label('Adres')->url(fn ($record) => $record->url, true),
                TextColumn::make('description')->label('Açıklama'),
                ToggleColumn::make('is_visible')->label('Sitede'),
            ])
            ->recordActions([EditAction::make()]);
    }
}
