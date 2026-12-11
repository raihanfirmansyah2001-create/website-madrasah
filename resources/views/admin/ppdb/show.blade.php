@extends('layouts.admin')

@section('title', 'Detail Pendaftar PPDB — ' . $registration->registration_number)
@section('page_title', 'Detail & Verifikasi Pendaftar PPDB')

@section('header_actions')
  <a href="{{ route('admin.ppdb.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Daftar PPDB</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
  <!-- Biodata & Berkas -->
  <div class="lg:col-span-7 flex flex-col gap-6">
    <div class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant/40 pb-4">
        <div>
          <span class="font-label text-label-sm text-royal-blue tabular-nums">{{ $registration->registration_number }}</span>
          <h2 class="font-headline text-headline-md text-primary-navy">{{ $registration->full_name }}</h2>
        </div>
        <span class="rounded-full px-3.5 py-1 font-label text-label-sm {{ $registration->statusBadgeClasses() }}">{{ $registration->statusLabel() }}</span>
      </div>

      <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body text-body-md">
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">NISN / NIK</dt><dd class="text-primary-navy tabular-nums">{{ $registration->nisn }} / {{ $registration->nik ?: '-' }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">Jenis Kelamin</dt><dd class="text-primary-navy">{{ $registration->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">Tempat, Tanggal Lahir</dt><dd class="text-primary-navy">{{ $registration->birth_place }}, {{ $registration->birth_date?->translatedFormat('d F Y') }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">Asal Sekolah</dt><dd class="text-primary-navy">{{ $registration->origin_school }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">Jalur Pendaftaran</dt><dd class="text-primary-navy">{{ $registration->trackLabel() }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">Nama Orang Tua / Wali</dt><dd class="text-primary-navy">{{ $registration->parent_name }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">WhatsApp Aktif</dt><dd class="text-primary-navy tabular-nums">{{ $registration->whatsapp_number }}</dd></div>
        <div><dt class="font-label text-label-sm text-light-on-surface-variant">Email Orang Tua</dt><dd class="text-primary-navy">{{ $registration->parent_email ?: '-' }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-label text-label-sm text-light-on-surface-variant">Alamat Lengkap</dt><dd class="text-primary-navy">{{ $registration->address }}</dd></div>
      </dl>
    </div>

    <div class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
      <h3 class="font-title text-title-md text-primary-navy">Berkas Persyaratan Terunggah (Penyimpanan Privat)</h3>
      @forelse($registration->documents as $doc)
        <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-4 flex items-center justify-between gap-4">
          <div>
            <p class="font-label text-label-lg text-primary-navy">{{ $doc->typeLabel() }}</p>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $doc->original_name }} ({{ $doc->file_size_kb }} KB)</p>
          </div>
          <a href="{{ route('admin.ppdb.document.download', $doc) }}" class="inline-flex items-center gap-1.5 rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">
            <span class="material-symbols-outlined text-body-lg">download</span><span>Unduh Berkas</span>
          </a>
        </div>
      @empty
        <p class="font-body text-body-md text-light-on-surface-variant">Calon siswa belum mengunggah berkas dokumen.</p>
      @endforelse
    </div>
  </div>

  <!-- Form Verifikasi -->
  <div class="lg:col-span-5">
    <form action="{{ route('admin.ppdb.status', $registration) }}" method="POST" class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
      @csrf @method('PATCH')
      <h3 class="font-title text-title-md text-primary-navy">Keputusan & Verifikasi Panitia</h3>

      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Status Pendaftaran</span>
        <select name="status" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          <option value="pending" {{ $registration->status === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
          <option value="revision" {{ $registration->status === 'revision' ? 'selected' : '' }}>Perbaikan Berkas</option>
          <option value="verified" {{ $registration->status === 'verified' ? 'selected' : '' }}>Terverifikasi (Siap Observasi)</option>
          <option value="accepted" {{ $registration->status === 'accepted' ? 'selected' : '' }}>Diterima</option>
          <option value="waitlist" {{ $registration->status === 'waitlist' ? 'selected' : '' }}>Cadangan</option>
          <option value="rejected" {{ $registration->status === 'rejected' ? 'selected' : '' }}>Tidak Diterima</option>
        </select>
      </label>

      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Jadwal Observasi & Wawancara</span>
        <input type="datetime-local" name="observation_schedule" value="{{ old('observation_schedule', $registration->observation_schedule?->format('Y-m-d\TH:i')) }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>

      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Catatan Panitia (Tampil di Cek Status)</span>
        <textarea name="verifier_notes" rows="4" placeholder="Misal: Berkas lengkap. Mohon hadir observasi membawa rapor asli." class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('verifier_notes', $registration->verifier_notes) }}</textarea>
      </label>

      @if($registration->verifier)
        <p class="font-body text-body-md text-light-on-surface-variant">Terakhir diperiksa oleh: <strong>{{ $registration->verifier->name }}</strong> ({{ $registration->verified_at?->translatedFormat('d M Y H:i') }})</p>
      @endif

      <button type="submit" class="rounded-full bg-royal-blue px-6 py-3 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Simpan Verifikasi</button>
    </form>
  </div>
</div>
@endsection
