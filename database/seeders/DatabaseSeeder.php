<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([LegacyContentSeeder::class, Guncelleme202612Seeder::class, Guncelleme202612bSeeder::class, Guncelleme202612cSeeder::class]);

        $email = env('ADMIN_EMAIL', 'info@stoatravel.com');
        if (! User::where('email', $email)->exists()) {
            $given = (string) env('ADMIN_PASSWORD');
            $password = $given !== '' ? $given : Str::password(16);
            User::create(['name' => 'Yönetici', 'email' => $email, 'password' => $password, 'role' => 'admin']);
            $this->command?->warn("Yönetici oluşturuldu: $email / ".($given !== '' ? '.env dosyasındaki ADMIN_PASSWORD' : $password));
        }
    }
}
