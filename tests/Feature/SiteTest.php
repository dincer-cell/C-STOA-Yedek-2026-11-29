<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Service;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_legacy_urls_still_work(): void
    {
        foreach (['/', '/hakkimizda', '/grup-sirketleri', '/iletisim', '/kongre-hizmetleri', '/rehber-ve-tur-hizmetleri', '/otel-hizmetleri', '/vize-hizmetleri', '/ucak-bileti-hizmetleri', '/transfer-hizmetleri'] as $url) {
            $this->get($url)->assertOk()->assertSee('<link rel="canonical"', false);
        }
    }

    public function test_duplicate_and_html_urls_redirect_once(): void
    {
        $this->get('/index')->assertRedirect('http://localhost/')->assertStatus(301);
        $this->get('/index.html')->assertStatus(301)->assertRedirect('http://localhost/');
        $this->get('/iletisim.html')->assertStatus(301)->assertRedirect('http://localhost/iletisim');
        $this->get('/olmayan-sayfa')->assertNotFound();
    }

    public function test_kongre_page_keeps_original_tabs_order_and_images(): void
    {
        $this->get('/kongre-hizmetleri')
            ->assertSeeInOrder(['Operasyon Hazırlıkları &amp; Proje Destek', 'Part-time Personel Temini', 'Ses Sistemleri', 'Workshop ve Aktiviteler Hazırlanması'], false)
            ->assertSee('btn-custom-1 active', false)
            ->assertSee('data-lightbox="bolum-0"', false)
            ->assertSee('stoa-resource.s3.eu-central-1.amazonaws.com/images/content/kongre-hizmetleri/sahne/1.jpeg', false);
    }

    public function test_home_uses_original_design_and_panel_content(): void
    {
        Setting::put(['hero_title' => "stoa\npanelden başlık"]);
        Service::where('slug', 'vize-hizmetleri')->update(['card_title' => "vize\nişlemleri"]);

        $this->get('/')
            ->assertSee('assets/css/main.css', false)
            ->assertSee('panelden başlık')
            ->assertSee('vize<br />', false)
            ->assertSee('videos/tur-hizmetleri.mp4#t=4.4', false)
            ->assertSeeInOrder(['kongre', 'rehber ve', 'otel', 'vize', 'uçak bileti', 'transfer']);
    }

    public function test_other_sites_come_from_panel_and_hidden_ones_disappear(): void
    {
        $this->get('/grup-sirketleri')
            ->assertSee('https://turunual.com', false)
            ->assertSee('https://gotransfertr.com', false);

        Brand::where('name', 'gotransfertr.com')->update(['is_visible' => false]);
        Brand::create(['name' => 'yenisite.com', 'url' => 'https://yenisite.com', 'is_visible' => true, 'sort' => 99]);

        $this->get('/grup-sirketleri')
            ->assertDontSee('https://gotransfertr.com', false)
            ->assertSee('https://yenisite.com', false);
        $this->get('/')->assertSee('yenisite.com'); // ana sayfa ve alt bilgi
    }

    public function test_unpublished_service_is_hidden(): void
    {
        Service::where('slug', 'otel-hizmetleri')->update(['is_published' => false]);
        $this->get('/otel-hizmetleri')->assertNotFound();
        $this->get('/')->assertDontSee('/otel-hizmetleri"', false);
    }

    public function test_panel_requires_login(): void
    {
        $this->get('/panel')->assertRedirect('/panel/login');
    }
}
