<?php

use App\Models\Service;
use Database\Seeders\Guncelleme202612bSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Yeni kurulumda DatabaseSeeder zaten çalıştırır; mevcut sitede burada uygulanır.
        if (Service::query()->exists()) {
            (new Guncelleme202612bSeeder)->run();
        }
    }

    public function down(): void {}
};
