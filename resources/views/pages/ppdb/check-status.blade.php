@extends('layouts.public')

@section('title', 'Cek Status PPDB — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="PORTAL PESERTA DIDIK BARU"
    title="Cek Status Pendaftaran PPDB"
    subtitle="Masukkan Nomor Registrasi dan NISN calon siswa untuk melihat status verifikasi berkas dan hasil seleksi."
    :breadcrumbs="[['label' => 'PPDB Online', 'url' => route('ppdb.register')], ['label' => 'Cek Status']]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-3xl mx-auto px-gutter-md sm:px-page-margin flex flex-col gap-6">
      <form method="GET" action="{{ route('ppdb.check-status') }}" class="rounded-2xl bg-light-surface-container-low p-6 border border-light-outline-variant/60 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Nomor Registrasi</span>
          <input type="text" name="no_registrasi" value="{{ $regNo }}" required placeholder="PPDB-2026-0142" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">NISN (10 Digit)</span>
          <input type="text" name="nisn" value="{{ $nisn }}" required maxlength="10" placeholder="0134567891" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
        </label>
        <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy transition-colors">Periksa Status</button>
      </form>

      @if($searched)
        @if($registration)
          <div class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-light-outline-variant/40 pb-4">
              <div>
                <p class="font-label text-label-sm text-royal-blue tabular-nums">{{ $registration->registration_number }}</p>
                <h2 class="font-headline text-headline-md text-primary-navy">{{ $registration->full_name }}</h2>
              </div>
              <span class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $registration->statusBadgeClasses() }}">{{ $registration->statusLabel() }}</span>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant">Asal Sekolah: <strong class="text-primary-navy">{{ $registration->origin_school }}</strong> • Jalur: <strong class="text-primary-navy">{{ $registration->trackLabel() }}</strong></p>
            @if($registration->observation_schedule)
              <p class="font-body text-body-md text-teal-deep">Jadwal Observasi: <strong>{{ $registration->observation_schedule->translatedFormat('l, d F Y H:i') }} WIB</strong></p>
            @endif
            @if($registration->verifier_notes)
              <div class="rounded-xl bg-light-blue p-4 font-body text-body-md text-primary-navy">
                <strong>Catatan Panitia:</strong> {{ $registration->verifier_notes }}
              </div>
            @endif
            <div>
              <a href="{{ route('ppdb.success', $registration->registration_number) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy">
                <span>Lihat & Cetak Kartu Bukti Pendaftaran</span>
                <span class="material-symbols-outlined text-title-md">arrow_forward</span>
              </a>
            </div>
          </div>
        @else
          <x-empty-state icon="search_off" title="Data Pendaftar Tidak Ditemukan" description="Pastikan Nomor Registrasi dan 10 digit NISN sesuai dengan bukti pendaftaran Anda." />
        @endif
      @endif
    </div>
  </section>
@endsection
