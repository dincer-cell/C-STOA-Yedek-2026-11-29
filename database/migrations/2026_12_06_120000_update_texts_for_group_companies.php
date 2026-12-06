<?php

use App\Models\Service;
use Database\Seeders\Guncelleme202612cSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (Service::query()->exists()) {
            (new Guncelleme202612cSeeder)->run();
        }
    }

    public function down(): void {}
};
