# STOA Travel – IHS'ye kurulum rehberi

IHS paketinde SSH yok. Kurulum tamamen **FTP (WinSCP)**, **IHS paneli** ve **phpMyAdmin** ile yapılır.
Operasyon uygulaması (`subdomains` klasörü ve `stoaarch` veritabanı) bu işlemlerden **etkilenmez**.

## Paket içeriği

`stoatravel-ihs-<sürüm>.zip` iki klasör içerir:

| Klasör | Nereye yüklenir | Ne içerir |
| --- | --- | --- |
| `stoa-app/` | FTP kökü: `/stoa-app` (httpdocs'un yanına) | Uygulama kodu, ayarlar. Web'den erişilemez. |
| `httpdocs/` | Önizlemede `/subdomains/yeni/httpdocs`, yayında `/httpdocs` | `index.php`, `.htaccess`, CSS/JS, `uploads/` |

## 1. Hazırlık (bir kez)

1. **PHP sürümü:** IHS paneli → PHP Ayarları → `PHP 8.2` veya üstü. Yayın gününe kadar ana sitede 8.0 kalabilir;
   önizleme alt alan adı aynı ayarı kullanıyorsa sürümü önizlemeden önce değiştirin (mevcut statik site bundan etkilenmez).
2. **Yeni veritabanı:** IHS paneli → Mysql Yönetimi → yeni veritabanı ve kullanıcı (ör. `stoasite`). `stoaarch`'a dokunmayın.
3. **Önizleme alt alan adı:** IHS paneli → Subdomain Yönetimi → `yeni.stoatravel.com`.

## 2. Dosyaları yükleme

1. Zip'i bilgisayarınızda açın.
2. WinSCP ile bağlanın. Sağ tarafta FTP köküne `stoa-app` klasörünü sürükleyin.
3. `httpdocs` klasörünün **içindekileri** `subdomains/yeni/httpdocs` içine sürükleyin.
4. Önizlemede `httpdocs/index.php` içindeki `__DIR__.'/../stoa-app'` satırını
   `__DIR__.'/../../../stoa-app'` yapın (alt alan adı klasörü iki seviye daha derinde).

## 3. Ayar dosyası

`stoa-app/.env.example` dosyasını `stoa-app/.env` olarak kopyalayıp doldurun (WinSCP'de sağ tık → Düzenle):

- `APP_URL=https://yeni.stoatravel.com` (yayında `https://stoatravel.com`)
- `SITE_PREVIEW=true` ve `SITE_NOINDEX=true` (önizleme), yayında ikisi `false`
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: 1. adımda açtığınız veritabanı
- `MAIL_PASSWORD`: boş bırakılabilir (site e-posta göndermiyor; panelde şifre sıfırlama için gerekirse doldurun)
- `ADMIN_PASSWORD`: panel için güçlü bir şifre
- `INSTALL_TOKEN`: yalnız sizin bildiğiniz rastgele bir kelime
- `UPLOADS_DIR=../subdomains/yeni/httpdocs/uploads` (yayında `../httpdocs/uploads`)

## 4. Kurulum

Tarayıcıda açın: `https://yeni.stoatravel.com/kurulum?token=INSTALL_TOKEN_DEĞERİ`

Sayfa “Kurulum tamamlandı” yazınca:
1. `.env` içindeki `INSTALL_TOKEN` satırını silin.
2. `https://yeni.stoatravel.com/panel` adresinden `ADMIN_EMAIL` ve `ADMIN_PASSWORD` ile girin.

Kurulum adresi bir kez çalışır (`stoa-app/storage/installed.lock`). Tekrar gerekirse o dosyayı silin.

## 5. Yayına alma (yayın günü, az trafikli saatte)

1. Mevcut `httpdocs` içeriğini bilgisayara yedekleyin (29.11.2026 yedeği zaten var), sunucuda `httpdocs` içindeki
   eski `.html` dosyalarını, `assets` ve `uploads` klasörlerini ve `.htaccess`'i `_eski-site` klasörüne taşıyın.
   Eski dosyaların hiçbiri yeni siteye geri yüklenmez (eski `uploads/bilimsel-program.pdf` artık gerekmiyor).
2. Paketteki `httpdocs` içeriğini `httpdocs`'a yükleyin (`index.php` orijinal hâliyle: `/../stoa-app`).
3. `.env`: `APP_URL=https://stoatravel.com`, `SITE_PREVIEW=false`, `SITE_NOINDEX=false`, `UPLOADS_DIR=../httpdocs/uploads`.
4. Ayar önbelleğini yenilemek için `stoa-app/bootstrap/cache/config.php` dosyasını silin.
5. Kontrol: `https://stoatravel.com/index` ve `https://stoatravel.com/iletisim.html` adreslerinin doğru sayfaya
   yönlendiğini, `https://www.stoatravel.com` adresinin `https://stoatravel.com`'a gittiğini görün.
6. Search Console → Site haritaları → `sitemap.xml` → Gönder.

**Geri dönüş (5 dakika):** `httpdocs` içindekileri `_yeni-site`'ye, `_eski-site` içindekileri `httpdocs`'a taşıyın.

## Güncelleme

Yeni sürümde yalnızca değişen dosyalar yüklenir. Kod değişikliğinden sonra `stoa-app/bootstrap/cache/` içindeki
`config.php`, `routes-v7.php` ve `packages.php`, `services.php` dosyalarını silin. Yeni tablo varsa paketle birlikte
kurulum adımı yeniden açıklanır.
