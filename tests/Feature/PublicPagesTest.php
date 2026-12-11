<?php

namespace Tests\Feature;

use App\Models\Document;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_routes_render_successfully_with_database_content(): void
    {
        $routes = [
            route('home') => 'Membangun Generasi Islami',
            route('profile') => 'Drs. H. Ahmad Fauzi',
            route('vision-mission') => 'Nilai Inti Madrasah',
            route('history') => 'Pendirian Awal Madrasah',
            route('organization') => 'Yayasan Pendidikan Islam Al-Hikmah',
            route('facilities') => 'Laboratorium Komputer',
            route('academic') => 'Program Tahfidz',
            route('teachers') => 'Ustadz Muhammad Yusuf',
            route('posts.index') => 'Tim Olimpiade Madrasah',
            route('posts.show', 'tim-olimpiade-madrasah-raih-medali-emas-ksm-provinsi') => 'Kompetisi Sains Madrasah',
            route('announcements') => 'Pembukaan Pendaftaran Gelombang I',
            route('agendas') => 'Pembagian Rapor Semester Ganjil',
            route('gallery.photos') => 'Literasi Perpustakaan Digital',
            route('gallery.videos') => 'Profil Resmi Madrasah Al-Hikmah 2026',
            route('documents.index') => 'Brosur',
            route('pages.show', 'panduan-persyaratan-ppdb') => 'Persyaratan Umum Pendaftaran',
            route('ppdb.register') => 'Formulir Pendaftaran Siswa Baru',
            route('ppdb.check-status') => 'Cek Status Pendaftaran PPDB',
            route('contact') => 'Kirim Pesan kepada Kami',
            route('search', ['q' => 'Olimpiade']) => 'Tim Olimpiade Madrasah',
        ];

        foreach ($routes as $url => $expectedText) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
        }
    }

    public function test_public_document_download_increments_counter_and_returns_file(): void
    {
        $doc = Document::firstOrFail();
        $initialCount = $doc->download_count;

        $response = $this->get(route('documents.download', $doc));
        $response->assertStatus(200);

        $this->assertEquals($initialCount + 1, $doc->fresh()->download_count);
    }

    public function test_contact_form_stores_message_in_database(): void
    {
        $response = $this->post(route('contact.store'), [
            'sender_name' => 'Bapak Hendra',
            'sender_contact' => '081299887766',
            'subject' => 'Pertanyaan Jadwal Kunjungan',
            'message' => 'Assalamu alaikum, kami ingin menjadwalkan kunjungan ke kampus madrasah.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Bapak Hendra',
            'subject' => 'Pertanyaan Jadwal Kunjungan',
            'status' => 'unread',
        ]);
    }
}
