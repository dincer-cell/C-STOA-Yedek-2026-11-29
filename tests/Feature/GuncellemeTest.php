<?php

namespace Tests\Feature;

use App\Filament\Pages\Guncelleme;
use App\Models\User;
use App\Support\Guncelleyici;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;
use ZipArchive;

class GuncellemeTest extends TestCase
{
    use RefreshDatabase;

    private function paket(array $files)
    {
        $path = tempnam(sys_get_temp_dir(), 'pkt').'.zip';
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE);
        foreach ($files as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();

        $bytes = file_get_contents($path);
        @unlink($path);

        return UploadedFile::fake()->createWithContent('stoa-guncelleme.zip', $bytes);
    }

    protected function tearDown(): void
    {
        @unlink(public_path('guncelleme-testi.txt'));
        foreach (glob(Guncelleyici::yedekKlasoru().'/*.zip') ?: [] as $f) {
            @unlink($f);
        }
        parent::tearDown();
    }

    public function test_only_admin_can_open(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'editor']))->get('/panel/guncelleme')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/panel/guncelleme')->assertOk()->assertSee('Kurulu sürüm');
    }

    public function test_package_is_applied_and_backed_up(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $surum = Guncelleyici::surum();

        Livewire::test(Guncelleme::class)
            ->set('data.paket', $this->paket([
                'stoa-app/surum.txt' => $surum."\n",
                'httpdocs/guncelleme-testi.txt' => 'yeni',
            ]))
            ->call('uygula')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertSame('yeni', file_get_contents(public_path('guncelleme-testi.txt')));
        $this->assertTrue(Guncelleyici::bekleyenVar());
        $this->assertCount(1, Guncelleyici::yedekler());

        Livewire::test(Guncelleme::class)->assertSet('hata', false)->assertSee('Güncelleme tamamlandı.');
        $this->assertFalse(Guncelleyici::bekleyenVar());
    }

    public function test_foreign_or_unsafe_packages_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach ([
            ['baska/dosya.php' => 'x', 'stoa-app/surum.txt' => '9'],
            ['stoa-app/.env' => 'APP_KEY=', 'stoa-app/surum.txt' => '9'],
            ['httpdocs/a.txt' => 'x'],
        ] as $files) {
            Livewire::test(Guncelleme::class)
                ->set('data.paket', $this->paket($files))
                ->call('uygula')
                ->assertSet('hata', true)
                ->assertNoRedirect();
        }
        $this->assertFalse(Guncelleyici::bekleyenVar());
    }
}
