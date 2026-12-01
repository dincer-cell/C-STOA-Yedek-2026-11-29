<?php

use Database\Seeders\Guncelleme202612Seeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['services', 'pages', 'brands'] as $table) {
            if (! Schema::hasColumn($table, 'en')) {
                Schema::table($table, fn (Blueprint $t) => $t->json('en')->nullable());
            }
        }

        // Canlı sitede içerik varsa güncellemeyi uygula (ilk kurulumda seeder zaten çağırır).
        if (\App\Models\Service::query()->exists()) {
            (new Guncelleme202612Seeder)->run();
        }
    }

    public function down(): void
    {
        foreach (['services', 'pages', 'brands'] as $table) {
            if (Schema::hasColumn($table, 'en')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('en'));
            }
        }
    }
};
