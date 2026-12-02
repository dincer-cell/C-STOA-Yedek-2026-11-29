<?php

namespace App\Filament\Pages;

use App\Support\Guncelleyici;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Throwable;

class Guncelleme extends Page
{
    protected string $view = 'filament.pages.guncelleme';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPathRoundedSquare;

    protected static string|\UnitEnum|null $navigationGroup = 'Ayarlar';

    protected static ?int $navigationSort = 90;

    protected static ?string $title = 'Güncelleme';

    protected static ?string $slug = 'guncelleme';

    public ?array $data = [];

    /** @var list<string> */
    public array $kayit = [];

    public bool $hata = false;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill();
        if (Guncelleyici::bekleyenVar()) {
            try {
                $this->kayit = Guncelleyici::tamamla();
                Notification::make()->title('Güncelleme tamamlandı')->body('Sürüm '.Guncelleyici::surum())->success()->send();
            } catch (Throwable $e) {
                $this->hata = true;
                $this->kayit = ['Veritabanı adımı başarısız: '.$e->getMessage()];
                report($e);
            }
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            FileUpload::make('paket')
                ->label('Güncelleme paketi (.zip)')
                ->helperText('Size gönderilen stoa-guncelleme.zip dosyasını seçin. Zip dosyasını açmayın.')
                ->disk('local')->directory('guncelleme')->visibility('private')
                ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed', 'application/octet-stream', 'multipart/x-zip'])
                ->maxSize(12288)
                ->preserveFilenames()
                ->required(),
        ]);
    }

    public function uygula(): void
    {
        $state = $this->form->getState();
        $path = Storage::disk('local')->path($state['paket']);
        $this->hata = false;
        try {
            $this->kayit = Guncelleyici::dosyalariUygula($path);
        } catch (Throwable $e) {
            $this->hata = true;
            $this->kayit = ['Güncelleme uygulanmadı: '.$e->getMessage()];
            Notification::make()->title('Güncelleme uygulanmadı')->body($e->getMessage())->danger()->send();

            return;
        } finally {
            @unlink($path);
        }

        // Yeni kod bir sonraki istekte yüklenir; veritabanı adımı orada tamamlanır.
        $this->redirect(static::getUrl());
    }

    public function geriAlAction(): Action
    {
        return Action::make('geriAl')
            ->label('Geri yükle')
            ->color('gray')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->requiresConfirmation()
            ->modalHeading('Bu yedeği geri yükle')
            ->modalDescription('Yedekteki dosyalar geri konur. Güncellemenin yaptığı veritabanı değişiklikleri (yeni alanlar, içerik) olduğu gibi kalır.')
            ->modalSubmitActionLabel('Evet, geri yükle')
            ->action(function (array $arguments) {
                $ad = basename((string) ($arguments['ad'] ?? ''));
                $file = Guncelleyici::yedekKlasoru().'/'.$ad;
                if (! is_file($file)) {
                    Notification::make()->title('Yedek bulunamadı')->danger()->send();

                    return;
                }
                try {
                    Guncelleyici::dosyalariUygula($file, yedektenDonus: true);
                } catch (Throwable $e) {
                    $this->hata = true;
                    $this->kayit = ['Geri yükleme başarısız: '.$e->getMessage()];

                    return;
                }
                $this->redirect(static::getUrl());
            });
    }

    public function getViewData(): array
    {
        return [
            'surum' => Guncelleyici::surum(),
            'yedekler' => array_slice(Guncelleyici::yedekler(), 0, 5),
            'php' => PHP_VERSION,
        ];
    }
}
