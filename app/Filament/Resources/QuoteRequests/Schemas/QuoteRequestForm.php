<?php

namespace App\Filament\Resources\QuoteRequests\Schemas;

use App\Models\QuoteRequest;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuoteRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Talep')->columns(2)->schema([
                Select::make('type')->label('Talep türü')->options(QuoteRequest::TYPES)->disabled(),
                TextInput::make('created_at')->label('Tarih')->disabled(),
                TextInput::make('name')->label('Ad soyad')->disabled(),
                TextInput::make('company')->label('Kurum')->disabled(),
                TextInput::make('phone')->label('Telefon')->disabled(),
                TextInput::make('email')->label('E-posta')->disabled(),
                KeyValue::make('details')->label('Ayrıntılar')->disabled()->columnSpanFull()->keyLabel('Alan')->valueLabel('Değer'),
                Textarea::make('message')->label('Mesaj')->disabled()->rows(4)->columnSpanFull(),
            ]),
            Section::make('Takip')->columns(2)->schema([
                Select::make('status')->label('Durum')->options(QuoteRequest::STATUSES)->required(),
                Textarea::make('internal_note')->label('İç not (müşteri görmez)')->rows(3)->columnSpanFull(),
            ]),
        ]);
    }
}
