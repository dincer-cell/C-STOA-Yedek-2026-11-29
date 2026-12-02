<?php

return [
    // Mevcut görsel ve videoların bulunduğu S3 deposu (herkese açık okuma).
    'legacy_media_base' => env('LEGACY_MEDIA_BASE', 'https://stoa-resource.s3.eu-central-1.amazonaws.com'),

    // Panelden yüklenen yeni dosyaların diski: uploads (IHS sunucusu, httpdocs/uploads).
    'upload_disk' => env('MEDIA_UPLOAD_DISK', 'uploads'),

    // Kanonik adres (www'siz, https).
    'canonical_host' => env('CANONICAL_HOST', 'stoatravel.com'),

    // Kapalı önizleme: arama motorlarına kapalı, teklif e-postası gönderilmez.
    'preview' => env('SITE_PREVIEW', false),
    'noindex' => env('SITE_NOINDEX', false),
];
