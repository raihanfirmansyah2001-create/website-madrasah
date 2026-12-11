<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->enum('module_type', ['post', 'announcement', 'agenda', 'gallery', 'document'])->index();
            $table->string('name', 100);
            $table->string('slug', 120);
            $table->enum('badge_style', ['gold', 'blue', 'teal', 'navy'])->default('blue');
            $table->timestamps();

            $table->unique(['module_type', 'slug']);
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 220);
            $table->string('slug', 240)->unique();
            $table->text('excerpt');
            $table->longText('content');
            $table->string('author_display_name', 120)->default('Tim Humas Madrasah');
            $table->string('thumbnail_path', 255)->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->string('meta_description', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 220);
            $table->string('slug', 240)->unique();
            $table->text('summary');
            $table->longText('content')->nullable();
            $table->string('attachment_path', 255)->nullable();
            $table->string('cta_label', 60)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->date('valid_until')->nullable();
            $table->enum('status', ['active', 'archived'])->default('active')->index();
            $table->boolean('is_pinned')->default(false);
            $table->date('published_date')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title', 220);
            $table->string('slug', 240)->unique();
            $table->date('event_date')->index();
            $table->date('end_date')->nullable();
            $table->string('time_label', 80);
            $table->string('location', 180);
            $table->text('description')->nullable();
            $table->enum('badge_color', ['navy', 'royal', 'teal', 'gold'])->default('navy');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 180)->nullable();
            $table->string('file_name', 200);
            $table->string('file_path', 255)->unique();
            $table->string('mime_type', 80);
            $table->unsignedInteger('file_size_kb')->default(0);
            $table->string('alt_text', 220)->nullable();
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->enum('media_type', ['photo', 'video'])->default('photo')->index();
            $table->string('title', 180);
            $table->text('caption')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->string('duration_label', 30)->nullable();
            $table->boolean('show_on_home')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('description')->nullable();
            $table->string('file_path', 255);
            $table->string('file_ext', 15)->default('pdf');
            $table->unsignedInteger('file_size_kb')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->date('published_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('media_files');
        Schema::dropIfExists('agendas');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('categories');
    }
};
