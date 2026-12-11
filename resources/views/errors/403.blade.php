@extends('layouts.public')

@section('title', 'Akses Ditolak (403) — Madrasah Al-Hikmah')

@section('content')
  <section class="py-20 bg-light-surface-container-low">
    <div class="max-w-2xl mx-auto px-page-margin text-center flex flex-col items-center gap-4">
      <span class="rounded-full bg-error/10 px-4 py-1 font-label text-label-sm text-error">403 Forbidden</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy">Akses Ditolak</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Anda tidak memiliki izin untuk mengakses halaman atau berkas ini.</p>
      <a href="{{ route('home') }}" class="mt-2 inline-flex items-center gap-2 rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Kembali ke Beranda</a>
    </div>
  </section>
@endsection
