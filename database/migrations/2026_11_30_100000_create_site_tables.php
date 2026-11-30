<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_items', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('type', 20)->default('image'); // image, video, document
            $table->string('disk', 20)->default('s3');     // s3 = mevcut stoa-resource deposu, public = sunucu
            $table->string('path');                        // depo içindeki yol, ör. images/content/...
            $table->string('folder')->nullable()->index(); // ör. Kongre / Sahne
            $table->string('alt')->nullable();
            $table->string('poster_path')->nullable();     // video kapak görseli
            $table->boolean('usage_allowed')->default(true);
            $table->unsignedInteger('size_kb')->nullable();
            $table->string('legacy_url')->nullable();
            $table->timestamps();
            $table->unique(['disk', 'path']);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->json('content')->nullable(); // blok düzenleyici
            $table->foreignId('cover_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('card_title')->nullable(); // ana sayfa kartı, satır başı için \n
            $table->string('color', 7)->nullable(); // başlık çizgisi rengi
            $table->json('sections')->nullable(); // [{title, body, media_ids[]}]
            $table->foreignId('cover_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->foreignId('video_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->decimal('video_start', 5, 1)->nullable(); // kart videosunun başlangıç saniyesi
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });



        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url')->nullable();
            $table->string('description')->nullable();
            $table->string('color', 7)->nullable(); // kart yazı/gölge rengi
            $table->foreignId('logo_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });


        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path')->unique();
            $table->string('to_path');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('hits')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('editor')->after('password'); // admin, editor
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
        foreach (['settings', 'redirects', 'brands', 'services', 'pages', 'media_items'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
