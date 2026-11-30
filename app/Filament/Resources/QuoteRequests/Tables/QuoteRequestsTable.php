<?php

namespace App\Filament\Resources\QuoteRequests\Tables;

use App\Models\QuoteRequest;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuoteRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Henüz talep yok')
            ->columns([
                TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('type')->label('Tür')->formatStateUsing(fn ($s) => QuoteRequest::TYPES[$s] ?? $s)->badge(),
                TextColumn::make('name')->label('Ad soyad')->searchable()->description(fn (QuoteRequest $r) => $r->company),
                TextColumn::make('phone')->label('Telefon')->url(fn (QuoteRequest $r) => $r->phone ? 'tel:'.preg_replace('/\s+/', '', $r->phone) : null),
                TextColumn::make('email')->label('E-posta')->url(fn (QuoteRequest $r) => $r->email ? 'mailto:'.$r->email : null)->toggleable(),
                SelectColumn::make('status')->label('Durum')->options(QuoteRequest::STATUSES)->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(QuoteRequest::STATUSES),
                SelectFilter::make('type')->label('Tür')->options(QuoteRequest::TYPES),
            ])
            ->recordActions([EditAction::make()->label('Aç')]);
    }
}
