@extends('layouts.public')

@section('title', 'Fasilitas Madrasah — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="SARANA & PRASARANA"
    title="Fasilitas Madrasah Modern"
    subtitle="Lingkungan belajar yang nyaman, aman, bersih, dan mendukung pengembangan potensi akademik maupun spiritual siswa."
    :breadcrumbs="[['label' => 'Profil', 'url' => route('profile')], ['label' => 'Fasilitas Madrasah']]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin grid grid-cols-1 md:grid-cols-2 gap-8">
      @forelse($facilities as $facility)
        <article class="rounded-2xl overflow-hidden bg-light-surface border border-light-outline-variant/60 shadow-sm">
          <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-64 object-cover">
          <div class="p-6">
            @if($facility->capacity_label)
              <span class="inline-flex rounded-full bg-light-blue px-3 py-0.5 font-label text-label-sm text-primary-navy mb-2">{{ $facility->capacity_label }}</span>
            @endif
            <h2 class="font-title text-title-md text-primary-navy">{{ $facility->name }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-2">{{ $facility->description }}</p>
          </div>
        </article>
      @empty
        <div class="md:col-span-2"><x-empty-state icon="domain" title="Belum Ada Data Fasilitas" /></div>
      @endforelse
    </div>
  </section>
@endsection
