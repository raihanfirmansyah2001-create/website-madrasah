@extends('layouts.public')

@section('title', 'Profil Madrasah — ' . ($settings['school_name'] ?? 'Madrasah Al-Hikmah'))

@section('content')
  <x-page-banner
    eyebrow="PROFIL LEMBAGA"
    :title="'Profil ' . ($settings['school_name'] ?? 'Madrasah Al-Hikmah')"
    subtitle="Mengenal lebih dekat identitas kelembagaan, sambutan pimpinan, dan komitmen pendidikan Islami terpadu."
    :breadcrumbs="[['label' => 'Profil Madrasah']]"
  />

  <!-- Sambutan Kepala Madrasah -->
  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-5">
        <div class="rounded-2xl bg-light-surface-container p-4 shadow-[0_20px_50px_-12px_rgba(18,59,131,0.14)]">
          @php
            $pImg = $settings['principal_photo'] ?? 'images/seed/principal-ahmad-fauzi.jpg';
            $pSrc = str_starts_with($pImg, 'images/') ? asset($pImg) : asset('storage/' . ltrim($pImg, '/'));
          @endphp
          <img src="{{ $pSrc }}" alt="{{ $settings['principal_name'] ?? 'Kepala Madrasah' }}" class="w-full h-96 object-cover rounded-xl">
          <div class="pt-4 px-2">
            <h2 class="font-title text-title-md text-primary-navy">{{ $settings['principal_name'] ?? 'Drs. H. Ahmad Fauzi, M.Pd.I' }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['principal_title'] ?? 'Kepala Madrasah Al-Hikmah' }}</p>
          </div>
        </div>
      </div>
      <div class="lg:col-span-7 flex flex-col gap-5">
        <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">SAMBUTAN KEPALA MADRASAH</span>
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy">{{ $settings['greeting_headline'] ?? 'Menyiapkan Generasi Qur\'ani yang Unggul di Era Digital' }}</h2>
        <p class="font-body text-body-lg text-light-on-surface-variant">{{ $settings['greeting_p1'] ?? '' }}</p>
        @if(!empty($settings['greeting_p2']))
          <p class="font-body text-body-lg text-light-on-surface-variant">{{ $settings['greeting_p2'] }}</p>
        @endif
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="{{ route('vision-mission') }}" class="rounded-full bg-royal-blue px-5 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy transition-colors">Visi & Misi</a>
          <a href="{{ route('history') }}" class="rounded-full border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Sejarah Madrasah</a>
          <a href="{{ route('organization') }}" class="rounded-full border border-light-outline-variant bg-light-surface px-5 py-2.5 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Struktur Organisasi</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Identitas Madrasah -->
  <section class="py-section-sm lg:py-section-lg bg-light-surface-container-low">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="mb-8">
        <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">DATA KELEMBAGAAN</span>
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy mt-1">Identitas Resmi Madrasah</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm">
          <p class="font-label text-label-sm text-light-on-surface-variant">NSM / NPSN</p>
          <p class="font-title text-title-md text-primary-navy mt-1 tabular-nums">{{ $settings['nsm_npsn'] ?? '121234040018 / 20409812' }}</p>
        </div>
        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm">
          <p class="font-label text-label-sm text-light-on-surface-variant">Status Akreditasi</p>
          <p class="font-title text-title-md text-teal-deep mt-1">{{ $settings['accreditation'] ?? 'Terakreditasi A (Unggul — BAN-S/M)' }}</p>
        </div>
        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm">
          <p class="font-label text-label-sm text-light-on-surface-variant">Kurikulum</p>
          <p class="font-title text-title-md text-primary-navy mt-1">{{ $settings['curriculum_name'] ?? 'Kurikulum Merdeka & Tahfidz Terpadu' }}</p>
        </div>
        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm">
          <p class="font-label text-label-sm text-light-on-surface-variant">Tahun Berdiri</p>
          <p class="font-title text-title-md text-primary-navy mt-1 tabular-nums">{{ $settings['founded_year'] ?? '2001 (25+ Tahun Pengabdian)' }}</p>
        </div>
        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm">
          <p class="font-label text-label-sm text-light-on-surface-variant">Penyelenggara</p>
          <p class="font-title text-title-md text-primary-navy mt-1">{{ $settings['foundation_name'] ?? 'Yayasan Pendidikan Islam Al-Hikmah' }}</p>
        </div>
        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm">
          <p class="font-label text-label-sm text-light-on-surface-variant">Alamat Kampus</p>
          <p class="font-title text-title-md text-primary-navy mt-1">{{ $settings['address_full'] ?? 'Jl. Pendidikan Islam No. 45, Sleman, DIY' }}</p>
        </div>
      </div>
    </div>
  </section>
@endsection
