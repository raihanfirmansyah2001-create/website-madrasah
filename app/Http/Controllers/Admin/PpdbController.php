<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbDocument;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PpdbController extends Controller
{
    public function index(Request $request): View
    {
        $query = PpdbRegistration::with('period')->latest('created_at');

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($q) {
                $sub->whereLike('registration_number', "%$q%")
                    ->orWhereLike('full_name', "%$q%")
                    ->orWhereLike('nisn', "%$q%")
                    ->orWhereLike('origin_school', "%$q%");
            });
        }
        if ($track = $request->query('track')) {
            $query->where('track', $track);
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $registrations = $query->paginate(15)->withQueryString();
        $totalRegistrations = PpdbRegistration::count();
        $periods = PpdbPeriod::orderByDesc('id')->get();

        return view('admin.ppdb.index', compact('registrations', 'totalRegistrations', 'periods'));
    }

    public function show(PpdbRegistration $registration): View
    {
        $registration->load(['period', 'documents', 'verifier']);

        return view('admin.ppdb.show', compact('registration'));
    }

    public function updateStatus(Request $request, PpdbRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,revision,verified,accepted,waitlist,rejected'],
            'observation_schedule' => ['nullable', 'date'],
            'verifier_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $registration->update([
            'status' => $data['status'],
            'observation_schedule' => $data['observation_schedule'] ?? null,
            'verifier_notes' => $data['verifier_notes'] ?? null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        ActivityLogger::log('ppdb.verify', "Memperbarui status PPDB {$registration->registration_number} menjadi {$data['status']}", $registration);

        return redirect()->route('admin.ppdb.show', $registration)->with('success', 'Status pendaftaran PPDB berhasil diperbarui.');
    }

    public function downloadDocument(PpdbDocument $document)
    {
        if (! Storage::disk('local')->exists($document->storage_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan di penyimpanan privat.');
        }

        return Storage::disk('local')->download($document->storage_path, $document->original_name);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = PpdbRegistration::with('period')->latest('created_at');
        if ($track = $request->query('track')) {
            $query->where('track', $track);
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $rows = $query->get();
        $fileName = 'rekap-ppdb-madrasah-al-hikmah-'.now()->format('Ymd-His').'.csv';

        ActivityLogger::log('ppdb.export', "Mengekspor {$rows->count()} data pendaftar PPDB ke CSV");

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel on Windows reads Indonesian characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No. Registrasi',
                'Gelombang',
                'Nama Lengkap',
                'NISN',
                'NIK',
                'L/P',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Asal Sekolah',
                'Jalur Pendaftaran',
                'Nama Orang Tua/Wali',
                'No. WhatsApp',
                'Alamat',
                'Status Berkas',
                'Jadwal Observasi',
                'Catatan Panitia',
                'Tanggal Daftar',
            ], ';');

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->registration_number,
                    $r->period?->wave_name.' '.$r->period?->academic_year,
                    $r->full_name,
                    $r->nisn,
                    $r->nik,
                    $r->gender,
                    $r->birth_place,
                    $r->birth_date?->format('Y-m-d'),
                    $r->origin_school,
                    $r->trackLabel(),
                    $r->parent_name,
                    $r->whatsapp_number,
                    $r->address,
                    $r->statusLabel(),
                    $r->observation_schedule?->format('Y-m-d H:i'),
                    $r->verifier_notes,
                    $r->created_at?->format('Y-m-d H:i'),
                ], ';');
            }
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year' => ['required', 'string', 'max:20'],
            'wave_name' => ['required', 'string', 'max:120'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->boolean('is_active')) {
            PpdbPeriod::query()->update(['is_active' => false]);
        }

        PpdbPeriod::create([
            'academic_year' => $data['academic_year'],
            'wave_name' => $data['wave_name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'quota' => $data['quota'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.ppdb.index')->with('success', 'Periode gelombang PPDB berhasil ditambahkan.');
    }

    public function togglePeriod(PpdbPeriod $period): RedirectResponse
    {
        $period->update(['is_active' => ! $period->is_active]);

        return redirect()->route('admin.ppdb.index')->with('success', 'Status gelombang PPDB diperbarui.');
    }
}
