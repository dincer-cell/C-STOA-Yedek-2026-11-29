<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
    /** Türe göre formda istenen ek alanlar. */
    public const FIELDS = [
        'kongre' => ['etkinlik_turu' => 'Etkinlik türü', 'sehir' => 'Şehir', 'tarih' => 'Tarih', 'kisi_sayisi' => 'Kişi sayısı', 'hizmetler' => 'İstenen hizmetler'],
        'tur' => ['tur' => 'Tur / bölge', 'tarih' => 'Tarih', 'kisi_sayisi' => 'Kişi sayısı'],
        'otel' => ['sehir' => 'Şehir / otel', 'giris' => 'Giriş tarihi', 'cikis' => 'Çıkış tarihi', 'kisi_sayisi' => 'Kişi sayısı'],
        'ucus' => ['nereden' => 'Nereden', 'nereye' => 'Nereye', 'tarih' => 'Gidiş / dönüş tarihi', 'kisi_sayisi' => 'Yolcu sayısı'],
        'transfer' => ['guzergah' => 'Güzergâh', 'tarih' => 'Tarih', 'kisi_sayisi' => 'Kişi sayısı', 'arac' => 'Araç tercihi'],
        'kiralama' => ['teslim' => 'Teslim yeri', 'tarih' => 'Tarih aralığı', 'arac' => 'Araç sınıfı'],
        'vize' => ['ulke' => 'Ülke', 'vize_turu' => 'Vize türü', 'tarih' => 'Seyahat tarihi'],
        'genel' => [],
    ];

    public function store(Request $request)
    {
        // Basit bot tuzağı: görünmeyen alan doluysa sessizce geç.
        if (filled($request->input('website'))) {
            return back()->with('quote_sent', true);
        }

        $type = array_key_exists($request->input('type'), self::FIELDS) ? $request->input('type') : 'genel';
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required_without:email|nullable|string|max:40',
            'email' => 'required_without:phone|nullable|email|max:160',
            'company' => 'nullable|string|max:160',
            'message' => 'nullable|string|max:3000',
            'details' => 'array',
            'details.*' => 'nullable|string|max:300',
            'kvkk' => 'accepted',
        ], [
            'name.required' => 'Lütfen adınızı yazın.',
            'phone.required_without' => 'Telefon veya e-posta bırakın.',
            'email.required_without' => 'Telefon veya e-posta bırakın.',
            'kvkk.accepted' => 'Devam etmek için aydınlatma metnini onaylayın.',
        ]);

        $labels = self::FIELDS[$type];
        $details = collect($data['details'] ?? [])->only(array_keys($labels))->filter()
            ->mapWithKeys(fn ($v, $k) => [$labels[$k] => $v])->all();

        $quote = QuoteRequest::create([
            'type' => $type,
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'company' => $data['company'] ?? null,
            'message' => $data['message'] ?? null,
            'details' => $details,
            'kvkk_consent' => true,
            'source_url' => substr((string) url()->previous(), 0, 250),
            'ip' => $request->ip(),
        ]);

        $to = Setting::get_('quote_email');
        if ($to && ! config('site.preview')) {
            try {
                $body = "Yeni teklif talebi (#{$quote->id})\n\nTür: ".QuoteRequest::TYPES[$type]."\nAd: {$quote->name}\nTelefon: {$quote->phone}\nE-posta: {$quote->email}\nKurum: {$quote->company}\n";
                foreach ($details as $k => $v) {
                    $body .= "$k: $v\n";
                }
                $body .= "\nMesaj:\n{$quote->message}\n\nPanel: ".url('panel/quote-requests/'.$quote->id.'/edit');
                Mail::raw($body, fn ($m) => $m->to($to)->subject('Yeni teklif talebi: '.QuoteRequest::TYPES[$type].' – '.$quote->name));
            } catch (\Throwable $e) {
                Log::warning('Teklif e-postası gönderilemedi: '.$e->getMessage());
            }
        }

        return back()->with('quote_sent', true);
    }
}
