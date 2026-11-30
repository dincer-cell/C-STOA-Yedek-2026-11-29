<?php

namespace App\Filament\Resources\Tours\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ToursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->emptyStateHeading('Henüz tur yok')
            ->emptyStateDescription('“Yeni Tur” ile ilk turunuzu ekleyin.')
            ->columns([
                TextColumn::make('title')->label('Tur')->searchable(),
                TextColumn::make('region')->label('Bölge')->searchable(),
                TextColumn::make('duration')->label('Süre'),
                TextColumn::make('price')->label('Fiyat')->money(fn ($record) => $record->currency)->placeholder('Teklif'),
                IconColumn::make('is_featured')->label('Öne çıkan')->boolean(),
                ToggleColumn::make('is_published')->label('Yayında'),
            ])
            ->recordActions([
                EditAction::make(),
                ReplicateAction::make()->label('Kopyala')
                    ->mutateRecordDataUsing(fn (array $data) => [...$data, 'slug' => $data['slug'].'-kopya', 'is_published' => false]),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
