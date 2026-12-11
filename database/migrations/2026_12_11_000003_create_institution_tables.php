<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_histories', function (Blueprint $table) {
            $table->id();
            $table->string('year_label', 20);
            $table->string('title', 200);
            $table->text('description');
            $table->enum('badge_color', ['navy', 'royal', 'teal', 'gold'])->default('royal');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('visions_missions', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['vision', 'mission', 'core_value'])->index();
            $table->string('title', 200);
            $table->text('description');
            $table->string('icon_name', 80)->nullable();
            $table->enum('accent_color', ['royal', 'teal', 'gold', 'navy'])->default('royal');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('organization_structures', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('level')->default(3)->index();
            $table->string('unit_label', 100);
            $table->string('person_name', 150);
            $table->string('role_description', 200)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->enum('accent_color', ['navy', 'royal', 'teal', 'gold'])->default('royal');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('slug', 190)->unique();
            $table->text('description');
            $table->string('image_path', 255)->nullable();
            $table->string('capacity_label', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('academic_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->text('short_description');
            $table->longText('full_description')->nullable();
            $table->string('icon_name', 80)->default('menu_book');
            $table->enum('icon_theme', ['teal', 'blue', 'navy', 'gold'])->default('blue');
            $table->boolean('show_on_home')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 40)->nullable();
            $table->string('full_name', 160);
            $table->string('position', 150);
            $table->enum('category', ['pimpinan', 'guru', 'tendik'])->default('guru')->index();
            $table->string('specialization', 200)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 190)->unique();
            $table->string('subtitle', 255)->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('banner_path', 255)->nullable();
            $table->boolean('show_in_footer')->default(true);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_description', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('academic_programs');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('organization_structures');
        Schema::dropIfExists('visions_missions');
        Schema::dropIfExists('school_histories');
    }
};
