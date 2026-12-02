<?php

namespace App\Filament\Resources\MediaItems\Tables;

use App\Models\MediaItem;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MediaItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('folder')
            ->paginated([24, 48, 96])
            ->columns([
                ImageColumn::make('thumb')->label('')
                    ->state(fn (MediaItem $r) => $r->isVideo() ? $r->poster_url : $r->url)
                    ->square()->size(64),
                TextColumn::make('title')->label('Başlık')->searchable()->description(fn (MediaItem $r) => $r->path),
                TextColumn::make('folder')->label('Klasör')->badge()->sortable(),
                TextColumn::make('type')->label('Tür')->formatStateUsing(fn ($s) => ['image' => 'Görsel', 'video' => 'Video', 'document' => 'Belge'][$s] ?? $s),
                TextColumn::make('size_kb')->label('Boyut')->suffix(' KB')->sortable(),
                IconColumn::make('alt')->label('Alt metin')->boolean()->state(fn (MediaItem $r) => filled($r->alt)),
                IconColumn::make('usage_allowed')->label('İzin')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tür')->options(['image' => 'Görsel', 'video' => 'Video', 'document' => 'Belge']),
                SelectFilter::make('folder')->label('Klasör')->options(fn () => MediaItem::query()->distinct()->pluck('folder', 'folder')->filter()->all()),
            ])
            ->recordActions([EditAction::make()]);
    }
}
