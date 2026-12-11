@extends('layouts.public')

@section('title', 'Program Akademik — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="KURIKULUM & UNGGULAN"
    title="Program Akademik Madrasah"
    subtitle="Integrasi Kurikulum Merdeka, KMA Kementerian Agama, dan pembinaan karakter Islami."
    :breadcrumbs="[['label' => 'Program Akademik']]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($programs as $program)
        @php
          $themeClass = match($program->icon_theme) {
            'teal' => 'bg-tertiary-95 text-teal-deep',
            'navy' => 'bg-primary-90 text-primary-navy',
            'gold' => 'bg-gold-soft text-on-gold-soft',
            default => 'bg-light-blue text-royal-blue',
          };
        @endphp
        <article id="{{ $program->slug }}" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-6 flex flex-col gap-3 scroll-mt-24">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $themeClass }}">
            <span class="material-symbols-outlined">{{ $program->icon_name }}</span>
          </div>
          <h2 class="font-title text-title-md text-primary-navy">{{ $program->title }}</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->full_description ?: $program->short_description }}</p>
        </article>
      @endforeach
    </div>
  </section>
@endsection
