@extends('layouts.public')

@section('title', 'Visi, Misi & Nilai Inti — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="ARAH & TUJUAN"
    title="Visi, Misi, dan Nilai Inti"
    subtitle="Landasan filosofis yang mengarahkan setiap proses pembelajaran dan pembinaan karakter di Madrasah Al-Hikmah."
    :breadcrumbs="[['label' => 'Profil', 'url' => route('profile')], ['label' => 'Visi & Misi']]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-col gap-12">
      @if($vision)
        <div class="rounded-2xl bg-gradient-to-r from-primary-navy to-royal-blue p-8 lg:p-12 text-on-primary-navy shadow-lg">
          <span class="inline-flex rounded-full bg-primary-10/60 px-4 py-1 font-label text-label-sm text-on-primary-navy mb-4">VISI MADRASAH</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary-navy text-balance">
            "{{ $vision->description }}"
          </h2>
        </div>
      @endif

      <div>
        <h2 class="font-headline text-headline-md text-primary-navy mb-6">Misi Madrasah</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          @foreach($missions as $m)
            @php
              $mColor = match($m->accent_color) {
                'teal' => 'bg-tertiary-95 text-teal-deep',
                'gold' => 'bg-gold-soft text-on-gold-soft',
                'navy' => 'bg-primary-90 text-primary-navy',
                default => 'bg-light-blue text-royal-blue',
              };
            @endphp
            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-6 flex items-start gap-4">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $mColor }}"><span class="material-symbols-outlined">{{ $m->icon_name ?: 'menu_book' }}</span></span>
              <div>
                <h3 class="font-title text-title-md text-primary-navy">{{ $m->title }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $m->description }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      @if($coreValues->isNotEmpty())
        <div>
          <h2 class="font-headline text-headline-md text-primary-navy mb-6">Nilai Inti Madrasah</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($coreValues as $val)
              <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 p-6 shadow-sm flex flex-col gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-light-blue text-royal-blue"><span class="material-symbols-outlined">{{ $val->icon_name ?: 'workspace_premium' }}</span></span>
                <h3 class="font-title text-title-md text-primary-navy">{{ $val->title }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $val->description }}</p>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
