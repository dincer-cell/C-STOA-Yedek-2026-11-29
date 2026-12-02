# stoatravel.com

STOA Travel & Organizasyon web sitesi ve yönetim paneli.

- **Altyapı:** Laravel 12, Filament 4 (panel: `/panel`), PHP 8.2+, MySQL/MariaDB
- **Tasarım:** Eski sitenin tasarımı aynen korunur (`public/assets/css/main.css`, `resources/views/legacy`).
  Panel ekleri ve mobil düzeltmeler ayrı dosyada: `public/assets/css/panel-ekleri.css`, `public/assets/js/panel-ekleri.js`.
  CDN'deki Bootstrap, jQuery, Animate.css ve Line Awesome dosyaları `public/assets/vendor` altında sunucuda tutulur.
- **Panelden yönetilen:** hizmet sayfaları (sol menü başlıkları, metinler, galeriler, ana sayfa kart videosu),
  Hakkımızda, diğer sitelerimiz (Online Hizmetlerimiz / Grup Şirketlerimiz), ana sayfa açılış yazısı ve videoları,
  iletişim bilgileri, alt bilgi, medya kütüphanesi, yönlendirmeler, kullanıcılar.
- **İçerik:** Eski statik siteden aktarıldı (`database/seeders/LegacyContentSeeder.php`). Görseller ve videolar
  mevcut S3 deposunda (`stoa-resource`) kalır, panelin medya kütüphanesine kayıtlıdır.
- **Adresler:** Eski 10 adres aynen korunur; `/index`, `.html` ve sondaki `/` tek adımda 301 (`app/Http/Middleware/LegacyUrls.php`).
  Ek yönlendirmeler panelden yönetilir.

## Geliştirme

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan serve
php artisan test
```

## IHS'ye yükleme

```bash
bash deploy/build-ihs.sh 1.0.0   # dist/stoatravel-ihs-1.0.0.zip
```

Adım adım kurulum: [docs/IHS-KURULUM.md](docs/IHS-KURULUM.md)
