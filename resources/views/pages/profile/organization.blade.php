@extends('layouts.public')

@section('title', 'Struktur Organisasi — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="TATA KELOLA LEMBAGA"
    title="Struktur Organisasi"
    subtitle="Susunan pimpinan dan unit pengelola Madrasah Al-Hikmah periode 2025–2029."
    :breadcrumbs="[['label' => 'Profil', 'url' => route('profile')], ['label' => 'Struktur Organisasi']]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-6xl mx-auto px-gutter-md sm:px-page-margin flex flex-col items-center gap-8">
      @if($level1->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full max-w-2xl">
          @foreach($level1 as $item)
            <div class="rounded-xl bg-light-surface-container border border-light-outline-variant/60 p-5 text-center">
              <span class="font-label text-label-sm {{ $item->accent_color === 'teal' ? 'text-teal-deep' : 'text-royal-blue' }}">{{ $item->unit_label }}</span>
              <h2 class="font-title text-title-md text-primary-navy mt-1">{{ $item->person_name }}</h2>
              @if($item->role_description)
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->role_description }}</p>
              @endif
            </div>
          @endforeach
        </div>
      @endif

      @foreach($level2 as $head)
        <div class="w-full max-w-md rounded-2xl bg-primary-navy p-6 text-center text-on-primary-navy shadow-lg">
          <img src="{{ $head->photo_url ?? asset('images/seed/principal-ahmad-fauzi.jpg') }}" alt="{{ $head->person_name }}" class="mx-auto h-20 w-20 rounded-full object-cover border-2 border-gold-accent mb-3">
          <span class="font-label text-label-sm text-gold-accent">{{ $head->unit_label }}</span>
          <h2 class="font-headline text-headline-sm text-on-primary-navy mt-1">{{ $head->person_name }}</h2>
          @if($head->role_description)
            <p class="font-body text-body-md text-primary-90 mt-1">{{ $head->role_description }}</p>
          @endif
        </div>
      @endforeach

      @if($level3->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 w-full">
          @foreach($level3 as $staff)
            <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm text-center">
              <span class="font-label text-label-sm text-royal-blue">{{ $staff->unit_label }}</span>
              <h3 class="font-title text-title-md text-primary-navy mt-1">{{ $staff->person_name }}</h3>
              @if($staff->role_description)
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $staff->role_description }}</p>
              @endif
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
