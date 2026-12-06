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
            ->assertSee('https://sdscyprus.com/tr/', false)
            ->assertSee('https://gotransfertr.com', false)
            ->assertDontSee('https://turunual.com', false)
            ->assertDontSee('https://hatayvize.com', false)
            ->assertSee('https://stoarentacar.com', false)
            ->assertSee('https://stoaprive.com', false)
            ->assertSee('media/brands/sds-cyprus-logo.svg', false)
            ->assertSee('media/brands/stoa-prive-logo.png', false);
        $this->get('/en/group-companies')->assertSee('Luxury Private Journeys')->assertSee('Car Rental');
        $this->get('/')->assertSee('SDS Cyprus')->assertDontSee('otelinial.com');

        Brand::where('name', 'GoTransfer TR')->update(['is_visible' => false]);
        Brand::create(['name' => 'yenisite.com', 'url' => 'https://yenisite.com', 'is_visible' => true, 'sort' => 99]);

        $this->get('/grup-sirketleri')
            ->assertDontSee('https://gotransfertr.com', false)
            ->assertSee('https://yenisite.com', false);
        $this->get('/')->assertSee('yenisite.com'); // ana sayfa ve alt bilgi
    }

    public function test_english_site(): void
    {
        $this->get('/en')->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('hreflang="tr" href="https://stoatravel.com/"', false)
            ->assertSee('/en/congress-services', false);
        $this->get('/en/congress-services')->assertOk()
            ->assertSee('Exhibition & Congress Stands (SDS Cyprus)')
            ->assertSee('<link rel="canonical" href="https://stoatravel.com/en/congress-services"', false)
            ->assertSee('hreflang="tr" href="https://stoatravel.com/kongre-hizmetleri"', false);
        $this->get('/en/transfer-services')->assertOk()->assertSee('gotransfertr.com', false);
        $this->get('/en/about-us')->assertOk();
        $this->get('/en/kongre-hizmetleri')->assertRedirect('/en/congress-services')->assertStatus(301);
        $this->get('/en/yok-boyle-sayfa')->assertNotFound();
        $this->get('/kongre-hizmetleri')->assertOk()
            ->assertSee('Fuar ve Kongre Standları (SDS Cyprus)')
            ->assertSee('hreflang="en" href="https://stoatravel.com/en/congress-services"', false);
    }

    public function test_sitemap_lists_both_languages(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<loc>http://localhost/en/congress-services</loc>', false)
            ->assertSee('hreflang="x-default"', false);
    }

    public function test_content_update_is_idempotent(): void
    {
        $before = Service::where('slug', 'kongre-hizmetleri')->first()->sections;
        $this->seed(\Database\Seeders\Guncelleme202612Seeder::class);
        $this->assertCount(count($before), Service::where('slug', 'kongre-hizmetleri')->first()->sections);
        $this->seed(\Database\Seeders\Guncelleme202612bSeeder::class);
        $this->assertSame(4, Brand::where('is_visible', true)->count());
    }

    public function test_texts_follow_group_companies(): void
    {
        $this->seed(\Database\Seeders\Guncelleme202612cSeeder::class); // tekrar çalıştırma güvenli olmalı
        $this->assertCount(7, Service::where('slug', 'transfer-hizmetleri')->first()->sections);
        $this->get('/transfer-hizmetleri')->assertSee('Araç Kiralama (Stoa Rent a Car)')->assertSee('https://stoarentacar.com', false);
        $this->get('/en/transfer-services')->assertSee('Car Rental (Stoa Rent a Car)');
        $this->get('/rehber-ve-tur-hizmetleri')->assertSee('Lüks Özel Turlar (Stoa Privé)');
        $this->get('/en/guide-and-tour-services')->assertSee('Luxury Private Journeys (Stoa Privé)');
        $this->get('/vize-hizmetleri')->assertDontSee('hatayvize');
        $this->get('/en/visa-services')->assertDontSee('hatayvize');
        $this->get('/hakkimizda')->assertSee('Stoa Privé');
        $this->get('/en/about-us')->assertSee('Stoa Rent a Car');
    }

    public function test_panel_forms_open(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();
        $this->actingAs($user);
        $service = Service::where('slug', 'kongre-hizmetleri')->first();
        $this->get('/panel/services/'.$service->id.'/edit')->assertOk();
        $page = \App\Models\Page::first();
        $this->get('/panel/pages/'.$page->id.'/edit')->assertOk();
        $this->get('/panel/brands/'.Brand::first()->id.'/edit')->assertOk();
        $this->get('/panel/settings')->assertOk();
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
