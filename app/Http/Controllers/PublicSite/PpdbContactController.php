<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\PpdbDocument;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PpdbContactController extends Controller
{
    public function showPpdbForm(): View
    {
        $activePeriod = PpdbPeriod::where('is_active', true)->latest('id')->first();
        $settings = SiteSetting::getAllCached();

        return view('pages.ppdb.register', compact('activePeriod', 'settings'));
    }

    public function submitPpdb(Request $request): RedirectResponse
    {
        $activePeriod = PpdbPeriod::where('is_active', true)->latest('id')->first();
        if (! $activePeriod) {
            return back()->withErrors(['ppdb' => 'Saat ini tidak ada gelombang pendaftaran PPDB yang dibuka.']);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
            'nisn' => ['required', 'digits:10'],
            'nik' => ['nullable', 'digits:16'],
            'gender' => ['required', 'in:L,P'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],
            'origin_school' => ['required', 'string', 'max:160'],
            'track' => ['required', 'in:reguler,prestasi,tahfidz'],
            'parent_name' => ['required', 'string', 'max:160'],
            'whatsapp_number' => ['required', 'string', 'min:9', 'max:25'],
            'parent_email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:1000'],
            'doc_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'doc_kk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'doc_akta' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'doc_rapor' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'nisn.digits' => 'NISN harus terdiri dari tepat 10 digit angka.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
        ]);

        $registration = DB::transaction(function () use ($request, $data, $activePeriod) {
            $year = now()->format('Y');
            $nextNumber = (PpdbRegistration::withTrashed()->max('id') ?? 0) + 1;
            $regNumber = sprintf('PPDB-%s-%04d', $year, $nextNumber);

            while (PpdbRegistration::withTrashed()->where('registration_number', $regNumber)->exists()) {
                $nextNumber++;
                $regNumber = sprintf('PPDB-%s-%04d', $year, $nextNumber);
            }

            $registration = PpdbRegistration::create([
                'period_id' => $activePeriod->id,
                'registration_number' => $regNumber,
                'full_name' => $data['full_name'],
                'nisn' => $data['nisn'],
                'nik' => $data['nik'] ?? null,
                'gender' => $data['gender'],
                'birth_place' => $data['birth_place'],
                'birth_date' => $data['birth_date'],
                'origin_school' => $data['origin_school'],
                'track' => $data['track'],
                'parent_name' => $data['parent_name'],
                'whatsapp_number' => $data['whatsapp_number'],
                'parent_email' => $data['parent_email'] ?? null,
                'address' => $data['address'],
                'status' => 'pending',
            ]);

            $fileFields = [
                'doc_photo' => 'photo',
                'doc_kk' => 'kk',
                'doc_akta' => 'akta',
                'doc_rapor' => 'rapor',
            ];

            foreach ($fileFields as $inputName => $docType) {
                if ($request->hasFile($inputName)) {
                    $file = $request->file($inputName);
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
                    $storedName = $docType.'-'.Str::lower(Str::random(6)).'.'.$ext;
                    // Store sensitively on private local disk (storage/app/private)
                    $path = $file->storeAs("ppdb/{$regNumber}", $storedName, 'local');

                    PpdbDocument::create([
                        'registration_id' => $registration->id,
                        'document_type' => $docType,
                        'original_name' => $file->getClientOriginalName(),
                        'storage_path' => $path,
                        'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                        'file_size_kb' => max(1, (int) ceil(($file->getSize() ?: 1024) / 1024)),
                    ]);
                }
            }

            return $registration;
        });

        return redirect()->route('ppdb.success', ['registrationNumber' => $registration->registration_number])
            ->with('success', 'Pendaftaran PPDB berhasil dikirim. Simpan nomor registrasi Anda.');
    }

    public function showPpdbSuccess(string $registrationNumber): View
    {
        $registration = PpdbRegistration::with(['period', 'documents'])
            ->where('registration_number', $registrationNumber)
            ->firstOrFail();

        return view('pages.ppdb.success', compact('registration'));
    }

    public function checkPpdbStatus(Request $request): View
    {
        $regNo = trim((string) $request->query('no_registrasi', ''));
        $nisn = trim((string) $request->query('nisn', ''));
        $registration = null;
        $searched = $regNo !== '' || $nisn !== '';

        if ($regNo !== '' && $nisn !== '') {
            $registration = PpdbRegistration::with(['period', 'documents'])
                ->where('registration_number', $regNo)
                ->where('nisn', $nisn)
                ->first();
        }

        return view('pages.ppdb.check-status', compact('regNo', 'nisn', 'registration', 'searched'));
    }

    public function showContact(): View
    {
        $settings = SiteSetting::getAllCached();

        return view('pages.contact.index', compact('settings'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        // Simple honeypot check
        if ($request->filled('website_hp')) {
            return back()->with('success', 'Pesan Anda telah kami terima.');
        }

        $data = $request->validate([
            'sender_name' => ['required', 'string', 'max:150'],
            'sender_contact' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'message.min' => 'Pesan minimal terdiri dari 10 karakter.',
        ]);

        ContactMessage::create([
            'sender_name' => $data['sender_name'],
            'sender_contact' => $data['sender_contact'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'unread',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Terima kasih, pesan Anda telah terkirim ke admin Madrasah Al-Hikmah.');
    }
}
