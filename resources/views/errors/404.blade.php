@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan (404) — Madrasah Al-Hikmah')

@section('content')
  <section class="py-20 bg-light-surface-container-low">
    <div class="max-w-2xl mx-auto px-page-margin text-center flex flex-col items-center gap-4">
      <span class="rounded-full bg-gold-soft px-4 py-1 font-label text-label-sm text-on-gold-soft">404 Not Found</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy">Halaman Tidak Ditemukan</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Halaman yang Anda cari mungkin telah dipindahkan atau URL tidak sesuai.</p>
      <a href="{{ route('home') }}" class="mt-2 inline-flex items-center gap-2 rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Kembali ke Beranda</a>
    </div>
  </section>
@endsection
