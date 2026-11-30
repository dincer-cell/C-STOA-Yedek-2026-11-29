<?php

namespace App\Filament\Pages;

use App\Filament\Support\MediaField;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Settings extends Page
{
    protected string $view = 'filament.pages.settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Ayarlar';

    protected static ?int $navigationSort = 70;

    protected static ?string $title = 'Site ayarları';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(Setting::all_());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('İletişim')->columns(2)->schema([
                TextInput::make('company_name')->label('Şirket unvanı')->columnSpanFull(),
                TextInput::make('phone')->label('Telefon'),
                TextInput::make('whatsapp')->label('WhatsApp (yalnız teyitli hat, ör. 905xxxxxxxxx)'),
                TextInput::make('email')->label('E-posta')->email(),
                TextInput::make('quote_email')->label('Teklif bildirimlerinin gideceği e-posta')->email(),
                Textarea::make('address')->label('Adres')->rows(3)->columnSpanFull(),
                TextInput::make('maps_embed')->label('Google Haritalar gömme adresi')->columnSpanFull(),
            ]),
            Section::make('Ana sayfa açılışı')->schema([
                TextInput::make('hero_title')->label('Başlık'),
                Textarea::make('hero_text')->label('Metin')->rows(2),
                MediaField::make('hero_media_id', 'Açılış görseli veya videosu'),
            ]),
            Section::make('Sosyal medya ve belgeler')->columns(2)->schema([
                TextInput::make('instagram')->label('Instagram')->url(),
                TextInput::make('facebook')->label('Facebook')->url(),
                TextInput::make('tursab_no')->label('TÜRSAB belge no'),
                TextInput::make('tursab_url')->label('TÜRSAB doğrulama adresi')->url(),
            ]),
            Section::make('SEO, ölçüm ve KVKK')->columns(2)->schema([
                Textarea::make('default_meta_description')->label('Varsayılan açıklama')->rows(2)->columnSpanFull(),
                TextInput::make('gtm_id')->label('Google Tag Manager'),
                TextInput::make('ga_id')->label('Google Analytics'),
                Textarea::make('kvkk_text')->label('Form altındaki KVKK aydınlatma metni')->rows(3)->columnSpanFull(),
            ]),
        ]);
    }

    public function save(): void
    {
        Setting::put($this->form->getState());
        Notification::make()->title('Ayarlar kaydedildi')->success()->send();
    }
}
