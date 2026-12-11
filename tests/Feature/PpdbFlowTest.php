<?php

namespace Tests\Feature;

use App\Models\PpdbRegistration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpdbFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_ppdb_registration_stores_private_documents_and_allows_status_check(): void
    {
        Storage::fake('local');

        $response = $this->post(route('ppdb.store'), [
            'full_name' => 'Rayyan Al-Ghifari',
            'nisn' => '0139988776',
            'nik' => '3404011005130009',
            'gender' => 'L',
            'birth_place' => 'Sleman',
            'birth_date' => '2013-05-10',
            'origin_school' => 'SDIT Luqman Al-Hakim',
            'track' => 'tahfidz',
            'parent_name' => 'Bapak Sulaiman',
            'whatsapp_number' => '081234567899',
            'parent_email' => 'sulaiman@example.com',
            'address' => 'Jl. Kaliurang KM 10, Sleman',
            'doc_photo' => UploadedFile::fake()->image('pasfoto.jpg'),
            'doc_kk' => UploadedFile::fake()->create('kk.pdf', 150, 'application/pdf'),
        ]);

        $registration = PpdbRegistration::where('nisn', '0139988776')->firstOrFail();
        $response->assertRedirect(route('ppdb.success', $registration->registration_number));

        $this->assertEquals(2, $registration->documents()->count());
        $kkDoc = $registration->documents()->where('document_type', 'kk')->firstOrFail();
        Storage::disk('local')->assertExists($kkDoc->storage_path);

        // Check status page
        $statusRes = $this->get(route('ppdb.check-status', [
            'no_registrasi' => $registration->registration_number,
            'nisn' => '0139988776',
        ]));
        $statusRes->assertStatus(200);
        $statusRes->assertSee('Rayyan Al-Ghifari');

        // Guest cannot download private document
        $this->get(route('admin.ppdb.document.download', $kkDoc))
            ->assertRedirect(route('admin.login'));

        // Admin Humas cannot download private PPDB document (403)
        $humas = User::where('role', 'admin_humas')->firstOrFail();
        $this->actingAs($humas)
            ->get(route('admin.ppdb.document.download', $kkDoc))
            ->assertStatus(403);

        // Panitia PPDB can download & verify
        $panitia = User::where('role', 'panitia_ppdb')->firstOrFail();
        $this->actingAs($panitia)
            ->get(route('admin.ppdb.document.download', $kkDoc))
            ->assertStatus(200);

        $this->actingAs($panitia)
            ->patch(route('admin.ppdb.status', $registration), [
                'status' => 'accepted',
                'verifier_notes' => 'Lulus seleksi jalur Tahfidz.',
            ])->assertRedirect();

        $this->assertEquals('accepted', $registration->fresh()->status);

        // Export CSV works
        $exportRes = $this->actingAs($panitia)->get(route('admin.ppdb.export'));
        $exportRes->assertStatus(200);
    }
}
