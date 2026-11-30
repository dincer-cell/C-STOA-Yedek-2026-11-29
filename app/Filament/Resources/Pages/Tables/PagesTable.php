<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Başlık')->searchable()->description(fn (Page $r) => '/'.$r->slug),
                ToggleColumn::make('is_published')->label('Yayında'),
                TextColumn::make('updated_at')->label('Güncelleme')->since(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('view')->label('Sitede gör')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Page $r) => url($r->slug), true),
            ]);
    }
}
