<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use ZipArchive;

/**
 * Panelden yüklenen güncelleme paketlerini uygular.
 * Paket yapısı: stoa-app/... (uygulama dosyaları) ve httpdocs/... (genel dosyalar), içinde stoa-app/surum.txt.
 * İki adımda çalışır: önce dosyalar yerleştirilir, sonraki istekte (yeni kodla) veritabanı güncellenir.
 */
class Guncelleyici
{
    public const BEKLEYEN = 'guncelleme/bekleyen.json';

    public static function surum(): string
    {
        return trim((string) @file_get_contents(base_path('surum.txt'))) ?: '1.1';
    }

    public static function yedekKlasoru(): string
    {
        return storage_path('app/guncelleme-yedekleri');
    }

    /** @return list<array{ad:string, boyut:int, tarih:int}> */
    public static function yedekler(): array
    {
        $files = glob(self::yedekKlasoru().'/*.zip') ?: [];
        rsort($files);

        return array_map(fn ($f) => ['ad' => basename($f), 'boyut' => filesize($f), 'tarih' => filemtime($f)], $files);
    }

    /**
     * Paketi kontrol eder, üzerine yazılacak dosyaları yedekler ve dosyaları yerleştirir.
     *
     * @return list<string> işlem kaydı
     */
    public static function dosyalariUygula(string $zipPath, bool $yedektenDonus = false): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Sunucuda Zip desteği yok.');
        }
        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('Dosya açılamadı. Geçerli bir .zip paketi seçin.');
        }

        $appDir = base_path();
        $webDir = public_path();
        $targets = [];
        $yeniSurum = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', (string) $zip->getNameIndex($i));
            if (str_ends_with($name, '/') || str_starts_with($name, '__MACOSX/')) {
                continue;
            }
            if (str_contains($name, '../') || str_starts_with($name, '/') || str_contains($name, ':')) {
                throw new RuntimeException('Pakette geçersiz dosya yolu var: '.$name);
            }
            if (str_starts_with($name, 'stoa-app/')) {
                $rel = substr($name, 9);
                if ($rel === '.env' || str_starts_with($rel, 'storage/')) {
                    throw new RuntimeException('Paket korunan bir dosyayı değiştirmeye çalışıyor: '.$name);
                }
                $targets[$i] = $appDir.'/'.$rel;
                if ($rel === 'surum.txt') {
                    $yeniSurum = trim((string) $zip->getFromIndex($i));
                }
            } elseif (str_starts_with($name, 'httpdocs/')) {
                $rel = substr($name, 9);
                if ($rel === 'index.php') {
                    throw new RuntimeException('Paket korunan bir dosyayı değiştirmeye çalışıyor: '.$name);
                }
                $targets[$i] = $webDir.'/'.$rel;
            } else {
                throw new RuntimeException('Bu bir STOA güncelleme paketi değil (beklenmeyen dosya: '.$name.').');
            }
        }
        if (! $targets) {
            throw new RuntimeException('Paket boş.');
        }
        if (! $yedektenDonus && ! $yeniSurum) {
            throw new RuntimeException('Bu bir STOA güncelleme paketi değil (surum.txt yok).');
        }

        $log = [];
        $eski = self::surum();

        // Üzerine yazılacak dosyaların yedeği
        @mkdir(self::yedekKlasoru(), 0755, true);
        $yedekAd = 'surum-'.$eski.'-'.date('Ymd-His').'.zip';
        $bk = new ZipArchive;
        if ($bk->open(self::yedekKlasoru().'/'.$yedekAd, ZipArchive::CREATE) !== true) {
            throw new RuntimeException('Yedek dosyası oluşturulamadı.');
        }
        $yedekli = 0;
        foreach ($targets as $i => $target) {
            if (is_file($target)) {
                $bk->addFile($target, $zip->getNameIndex($i));
                $yedekli++;
            }
        }
        if ($yedekli === 0) {
            $bk->addFromString('stoa-app/surum.txt', $eski."\n");
        }
        $bk->close();
        $log[] = "Mevcut dosyaların yedeği alındı ($yedekli dosya): $yedekAd";

        // Dosyaları yerleştir
        $n = 0;
        foreach ($targets as $i => $target) {
            $dir = dirname($target);
            if (! is_dir($dir) && ! @mkdir($dir, 0755, true)) {
                throw new RuntimeException('Klasör oluşturulamadı: '.$dir);
            }
            if (file_put_contents($target, $zip->getFromIndex($i)) === false) {
                throw new RuntimeException('Dosya yazılamadı: '.$target);
            }
            $n++;
        }
        $zip->close();
        $log[] = "$n dosya yerleştirildi.";

        self::onbellekleriSil();
        $log[] = $yedektenDonus ? "Yedekten dönüldü: $eski → ".self::surum() : "Sürüm: $eski → ".($yeniSurum ?? self::surum());

        // Veritabanı adımı bir sonraki istekte, yeni kodla çalışır.
        @mkdir(dirname(storage_path('app/'.self::BEKLEYEN)), 0755, true);
        file_put_contents(storage_path('app/'.self::BEKLEYEN), json_encode($log, JSON_UNESCAPED_UNICODE));

        return $log;
    }

    public static function bekleyenVar(): bool
    {
        return is_file(storage_path('app/'.self::BEKLEYEN));
    }

    /** Dosyalar yerleştirildikten sonra: veritabanı güncellemesi ve önbellek. */
    public static function tamamla(): array
    {
        $file = storage_path('app/'.self::BEKLEYEN);
        $log = json_decode((string) @file_get_contents($file), true) ?: [];
        @unlink($file);

        Artisan::call('migrate', ['--force' => true]);
        $log[] = trim(Artisan::output()) ?: 'Veritabanı güncel.';
        // optimize yeni bir uygulama örneği kurar; sayfa bozulmasın diye yanıt gönderildikten sonra çalışır.
        if (! app()->runningUnitTests()) {
            app()->terminating(fn () => Artisan::call('optimize'));
        }
        $log[] = 'Güncelleme tamamlandı.';

        return $log;
    }

    public static function onbellekleriSil(): void
    {
        foreach (glob(base_path('bootstrap/cache/*.php')) ?: [] as $f) {
            @unlink($f);
        }
        foreach (glob(storage_path('framework/views/*.php')) ?: [] as $f) {
            @unlink($f);
        }
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
    }
}
