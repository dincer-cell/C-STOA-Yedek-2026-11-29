<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * SSH olmayan IHS hostingi için tek seferlik kurulum:
 * /kurulum?token=INSTALL_TOKEN  → anahtar üretir, tabloları kurar, içeriği aktarır, önbelleği hazırlar.
 * Bitince storage/installed.lock yazılır ve adres bir daha çalışmaz.
 */
class InstallController
{
    public function __invoke(Request $request)
    {
        $lock = storage_path('installed.lock');
        $token = (string) env('INSTALL_TOKEN');
        abort_if($token === '' || File::exists($lock) || ! hash_equals($token, (string) $request->query('token')), 404);

        @set_time_limit(300);
        $log = [];

        if (! config('app.key')) {
            $key = 'base64:'.base64_encode(random_bytes(32));
            $envPath = base_path('.env');
            File::put($envPath, preg_replace('/^APP_KEY=.*$/m', 'APP_KEY='.$key, File::get($envPath)));
            config(['app.key' => $key]);
            $log[] = 'Uygulama anahtarı üretildi.';
        }

        // Yarım kalmış bir önceki denemenin tablolarını temizleyip baştan kur (kurulum hiç bitmediyse).
        $command = Schema::hasTable('services') ? 'migrate' : 'migrate:fresh';
        Artisan::call($command, ['--force' => true]);
        $log[] = trim(Artisan::output()) ?: 'Tablolar güncel.';

        if (Service::count() === 0) {
            Artisan::call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
            $log[] = 'Mevcut site içeriği ve medya kayıtları aktarıldı. '.trim(Artisan::output());
        }

        File::ensureDirectoryExists(config('filesystems.disks.uploads.root').'/media');
        Artisan::call('optimize');
        $log[] = 'Önbellek hazırlandı.';

        File::put($lock, now()->toDateTimeString());
        $log[] = 'Kurulum tamamlandı. Şimdi .env dosyasındaki INSTALL_TOKEN satırını silin.';

        return response(implode("\n\n", $log), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
