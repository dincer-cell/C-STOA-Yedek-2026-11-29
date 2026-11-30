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
            $table->string('menu_group', 20)->default('seyahat'); // kongre, seyahat, transfer
            $table->string('subtitle')->nullable();
            $table->text('excerpt')->nullable();
            $table->json('sections')->nullable(); // [{title, body, media_ids[]}]
            $table->foreignId('cover_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->foreignId('video_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->string('quote_type', 20)->nullable(); // hangi teklif formu
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('region')->nullable();
            $table->string('duration')->nullable();
            $table->string('dates')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 3)->default('TRY');
            $table->string('price_note')->nullable();
            $table->text('summary')->nullable();
            $table->json('program')->nullable(); // [{day, title, body}]
            $table->text('includes')->nullable();
            $table->text('excludes')->nullable();
            $table->foreignId('cover_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->json('gallery')->nullable(); // media id listesi
            $table->string('meta_description', 320)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('city')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('role')->nullable(); // STOA'nın gerçek rolü
            $table->text('description')->nullable();
            $table->unsignedInteger('attendees')->nullable();
            $table->boolean('attendees_verified')->default(false);
            $table->foreignId('cover_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->json('gallery')->nullable();
            $table->boolean('permission_granted')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url')->nullable();
            $table->string('description')->nullable();
            $table->foreignId('logo_media_id')->nullable()->constrained('media_items')->nullOnDelete();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // kongre, tur, otel, ucus, transfer, vize, genel
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->json('details')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('yeni'); // yeni, arandi, teklif, kapandi
            $table->text('internal_note')->nullable();
            $table->boolean('kvkk_consent')->default(false);
            $table->string('source_url')->nullable();
            $table->string('ip', 45)->nullable();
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
        foreach (['settings', 'redirects', 'quote_requests', 'brands', 'projects', 'tours', 'services', 'pages', 'media_items'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
