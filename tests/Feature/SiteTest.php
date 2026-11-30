<?php

namespace Tests\Feature;

use App\Models\QuoteRequest;
use App\Models\Tour;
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

    public function test_kongre_page_shows_all_sections_and_legacy_images(): void
    {
        $this->get('/kongre-hizmetleri')
            ->assertSee('Teknik prodüksiyon')
            ->assertSee('Workshop ve Aktiviteler Hazırlanması')
            ->assertSee('stoa-resource.s3.eu-central-1.amazonaws.com/images/content/kongre-hizmetleri/sahne/1.jpeg', false);
    }

    public function test_quote_form_is_stored(): void
    {
        $this->from('/kongre-hizmetleri')->post('/teklif', [
            'type' => 'kongre', 'name' => 'Test Kişi', 'phone' => '0530 000 00 00',
            'details' => ['sehir' => 'Hatay', 'kisi_sayisi' => '250', 'bilinmeyen' => 'x'], 'kvkk' => '1',
        ])->assertRedirect('/kongre-hizmetleri');

        $q = QuoteRequest::sole();
        $this->assertSame('kongre', $q->type);
        $this->assertSame(['Şehir' => 'Hatay', 'Kişi sayısı' => '250'], $q->details);
    }

    public function test_quote_form_requires_contact_and_consent(): void
    {
        $this->post('/teklif', ['type' => 'tur', 'name' => 'A'])->assertSessionHasErrors(['phone', 'email', 'kvkk']);
        $this->assertSame(0, QuoteRequest::count());
    }

    public function test_honeypot_drops_bots(): void
    {
        $this->post('/teklif', ['name' => 'Bot', 'phone' => '1', 'kvkk' => '1', 'website' => 'spam'])->assertRedirect();
        $this->assertSame(0, QuoteRequest::count());
    }

    public function test_tours_are_hidden_until_published(): void
    {
        $tour = Tour::create(['slug' => 'kapadokya', 'title' => 'Kapadokya Turu']);
        $this->get('/rehber-ve-tur-hizmetleri/kapadokya')->assertNotFound();
        $tour->update(['is_published' => true]);
        $this->get('/rehber-ve-tur-hizmetleri/kapadokya')->assertOk()->assertSee('Kapadokya Turu');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/rehber-ve-tur-hizmetleri/kapadokya');
    }

    public function test_panel_requires_login(): void
    {
        $this->get('/panel')->assertRedirect('/panel/login');
    }
}
