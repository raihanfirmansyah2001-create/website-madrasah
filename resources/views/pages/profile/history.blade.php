@extends('layouts.public')

@section('title', 'Sejarah Madrasah — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="JEJAK LANGKAH"
    title="Sejarah Madrasah Al-Hikmah"
    subtitle="Lebih dari dua dekade mengabdi mencetak generasi Muslim yang unggul dalam ilmu pengetahuan dan akhlak mulia."
    :breadcrumbs="[['label' => 'Profil', 'url' => route('profile')], ['label' => 'Sejarah Madrasah']]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-5xl mx-auto px-gutter-md sm:px-page-margin flex flex-col gap-8">
      <div class="rounded-2xl overflow-hidden shadow-md">
        @php
          $cImg = $settings['about_image'] ?? 'images/seed/campus-building.jpg';
          $cSrc = str_starts_with($cImg, 'images/') ? asset($cImg) : asset('storage/' . ltrim($cImg, '/'));
        @endphp
        <img src="{{ $cSrc }}" alt="Kampus Madrasah Al-Hikmah saat ini" class="w-full h-80 object-cover">
      </div>

      <div class="flex flex-col gap-6">
        @foreach($histories as $item)
          @php
            $bColor = match($item->badge_color) {
              'royal' => 'bg-royal-blue text-on-royal-blue',
              'teal' => 'bg-teal-deep text-on-teal-deep',
              'gold' => 'bg-gold-accent text-on-gold-accent',
              default => 'bg-primary-navy text-on-primary-navy',
            };
          @endphp
          <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-6 flex flex-col sm:flex-row gap-4">
            <div class="shrink-0 flex h-12 w-24 items-center justify-center rounded-full {{ $bColor }} font-headline text-title-md tabular-nums">{{ $item->year_label }}</div>
            <div>
              <h2 class="font-title text-title-md text-primary-navy">{{ $item->title }}</h2>
              <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $item->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
