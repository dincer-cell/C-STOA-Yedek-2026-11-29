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
            Section::make('Ana sayfa açılışı')->schema([
                Textarea::make('hero_title')->label('Büyük başlık')->rows(3)->helperText('Her satır sitede ayrı satırda görünür.'),
                Textarea::make('hero_text')->label('Tanıtım metni')->rows(5),
                MediaField::make('hero_video_1', 'Sağdaki 1. video', 'video'),
                MediaField::make('hero_video_2', 'Sağdaki 2. video', 'video'),
                MediaField::make('hero_video_3', 'Sağdaki 3. video', 'video'),
            ]),
            Section::make('İletişim')->columns(2)->schema([
                TextInput::make('company_name')->label('Şirket unvanı')->columnSpanFull(),
                TextInput::make('phone')->label('Telefon'),
                TextInput::make('email')->label('E-posta')->email(),
                Textarea::make('address')->label('Adres')->rows(4)->columnSpanFull()->helperText('Her satır sitede ayrı satırda görünür.'),
                TextInput::make('maps_embed')->label('Google Haritalar gömme adresi')->columnSpanFull(),
            ]),
            Section::make('Alt bilgi ve sosyal medya')->columns(2)->schema([
                Textarea::make('footer_text')->label('Logonun altındaki yazı')->rows(2)->columnSpanFull(),
                TextInput::make('copyright')->label('Telif satırı')->helperText('{yil} yazan yere içinde bulunulan yıl gelir.')->columnSpanFull(),
                TextInput::make('instagram')->label('Instagram')->url(),
                TextInput::make('facebook')->label('Facebook')->url(),
                TextInput::make('tursab_url')->label('TÜRSAB doğrulama adresi')->url()->columnSpanFull(),
            ]),
            Section::make('İngilizce (English)')->columns(2)->collapsed()->description('Sitenin /en sürümünde kullanılır. Boş bırakılırsa Türkçesi gösterilir.')->schema([
                Textarea::make('hero_title_en')->label('Büyük başlık')->rows(3),
                Textarea::make('hero_text_en')->label('Tanıtım metni')->rows(5),
                Textarea::make('footer_text_en')->label('Logonun altındaki yazı')->rows(2),
                TextInput::make('copyright_en')->label('Telif satırı'),
                Textarea::make('default_meta_description_en')->label('Varsayılan açıklama (SEO)')->rows(2)->columnSpanFull(),
            ]),
            Section::make('SEO ve ölçüm')->columns(2)->collapsed()->schema([
                Textarea::make('default_meta_description')->label('Varsayılan açıklama')->rows(2)->columnSpanFull(),
                TextInput::make('gtm_id')->label('Google Tag Manager'),
                TextInput::make('ga_id')->label('Google Analytics'),
            ]),
        ]);
    }

    public function save(): void
    {
        Setting::put($this->form->getState());
        Notification::make()->title('Ayarlar kaydedildi')->success()->send();
    }
}
