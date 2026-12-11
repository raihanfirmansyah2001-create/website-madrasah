@extends('layouts.public')

@section('title', 'Bukti Pendaftaran PPDB — ' . $registration->registration_number)

@section('content')
  <section class="py-12 lg:py-16 bg-light-surface-container-low">
    <div class="max-w-3xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="rounded-2xl bg-light-surface p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-light-outline-variant/50 pb-5">
          <div>
            <span class="inline-flex rounded-full bg-tertiary-95 px-3 py-1 font-label text-label-sm text-teal-deep">Pendaftaran Berhasil Tercatat</span>
            <h1 class="font-headline text-headline-md text-primary-navy mt-2">Kartu Bukti Registrasi PPDB</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $registration->period?->wave_name }} • Tahun Ajaran {{ $registration->period?->academic_year }}</p>
          </div>
          <div class="rounded-xl bg-primary-navy px-5 py-3 text-on-primary-navy text-center">
            <p class="font-label text-label-sm text-primary-80">Nomor Registrasi</p>
            <p class="font-headline text-title-md tabular-nums">{{ $registration->registration_number }}</p>
          </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body text-body-md">
          <div><dt class="font-label text-label-sm text-light-on-surface-variant">Nama Calon Siswa</dt><dd class="font-medium text-primary-navy">{{ $registration->full_name }}</dd></div>
          <div><dt class="font-label text-label-sm text-light-on-surface-variant">NISN</dt><dd class="tabular-nums text-primary-navy">{{ $registration->nisn }}</dd></div>
          <div><dt class="font-label text-label-sm text-light-on-surface-variant">Asal Sekolah</dt><dd class="text-primary-navy">{{ $registration->origin_school }}</dd></div>
          <div><dt class="font-label text-label-sm text-light-on-surface-variant">Jalur Pendaftaran</dt><dd class="text-primary-navy">{{ $registration->trackLabel() }}</dd></div>
          <div><dt class="font-label text-label-sm text-light-on-surface-variant">Nama Orang Tua / Wali</dt><dd class="text-primary-navy">{{ $registration->parent_name }}</dd></div>
          <div><dt class="font-label text-label-sm text-light-on-surface-variant">Status Verifikasi</dt><dd><span class="rounded-full px-3 py-0.5 font-label text-label-sm {{ $registration->statusBadgeClasses() }}">{{ $registration->statusLabel() }}</span></dd></div>
        </dl>

        @if($registration->documents->isNotEmpty())
          <div class="rounded-xl bg-light-surface-container-low p-4 border border-light-outline-variant/40">
            <p class="font-label text-label-sm text-primary-navy mb-2">Berkas Terunggah:</p>
            <ul class="list-disc pl-5 font-body text-body-md text-light-on-surface-variant">
              @foreach($registration->documents as $doc)
                <li>{{ $doc->typeLabel() }} ({{ $doc->original_name }})</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="flex flex-wrap items-center gap-3 pt-2 no-print">
          <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-6 py-3 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">
            <span class="material-symbols-outlined text-title-md">print</span><span>Cetak / Simpan PDF</span>
          </button>
          <a href="{{ route('ppdb.check-status', ['no_registrasi' => $registration->registration_number, 'nisn' => $registration->nisn]) }}" class="rounded-full border border-light-outline-variant bg-light-surface px-6 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue">Cek Status Seleksi</a>
        </div>
      </div>
    </div>
  </section>
@endsection
