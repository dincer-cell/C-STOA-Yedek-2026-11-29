<?php

namespace App\Filament\Resources\Services\Tables;

use App\Models\Service;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Başlık')->searchable()->description(fn (Service $r) => '/'.$r->slug),
                TextColumn::make('sort')->label('Sıra')->sortable(),
                TextColumn::make('sections')->label('Bölüm')->state(fn (Service $r) => count($r->sections ?? [])),
                ToggleColumn::make('is_published')->label('Yayında'),
                TextColumn::make('updated_at')->label('Güncelleme')->since(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('view')->label('Sitede gör')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Service $r) => url($r->slug), true),
            ]);
    }
}
