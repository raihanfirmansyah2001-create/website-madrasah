<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_periods', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 20);
            $table->string('wave_name', 120);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('quota')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('ppdb_periods')->restrictOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('registration_number', 30)->unique();
            $table->string('full_name', 160);
            $table->char('nisn', 10)->index();
            $table->char('nik', 16)->nullable();
            $table->enum('gender', ['L', 'P'])->default('L');
            $table->string('birth_place', 100);
            $table->date('birth_date');
            $table->string('origin_school', 160);
            $table->enum('track', ['reguler', 'prestasi', 'tahfidz'])->default('reguler')->index();
            $table->string('parent_name', 160);
            $table->string('whatsapp_number', 25);
            $table->string('parent_email', 150)->nullable();
            $table->text('address');
            $table->enum('status', ['pending', 'revision', 'verified', 'accepted', 'waitlist', 'rejected'])->default('pending')->index();
            $table->dateTime('observation_schedule')->nullable();
            $table->text('verifier_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ppdb_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('ppdb_registrations')->cascadeOnDelete();
            $table->enum('document_type', ['photo', 'kk', 'akta', 'rapor', 'sertifikat_prestasi']);
            $table->string('original_name', 220);
            $table->string('storage_path', 255);
            $table->string('mime_type', 80);
            $table->unsignedInteger('file_size_kb')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name', 150);
            $table->string('sender_contact', 150);
            $table->string('subject', 200);
            $table->text('message');
            $table->enum('status', ['unread', 'read', 'replied'])->default('unread')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('ppdb_documents');
        Schema::dropIfExists('ppdb_registrations');
        Schema::dropIfExists('ppdb_periods');
    }
};
