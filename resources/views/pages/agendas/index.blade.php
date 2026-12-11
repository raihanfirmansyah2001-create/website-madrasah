@extends('layouts.public')

@section('title', 'Agenda Kegiatan — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="KALENDER KEGIATAN"
    title="Agenda Kegiatan Madrasah"
    subtitle="Jadwal kegiatan akademik, keagamaan, dan kesiswaan Madrasah Al-Hikmah."
    :breadcrumbs="[['label' => 'Agenda Kegiatan']]"
  >
    <div class="flex flex-wrap gap-2 mt-6">
      <a href="{{ route('agendas') }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ empty($catSlug) ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Semua</a>
      @foreach($categories as $cat)
        <a href="{{ route('agendas', ['kategori' => $cat->slug]) }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $catSlug === $cat->slug ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">{{ $cat->name }}</a>
      @endforeach
    </div>
  </x-page-banner>

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-5xl mx-auto px-gutter-md sm:px-page-margin grid grid-cols-1 gap-5">
      @forelse($agendas as $agenda)
        @php
          $boxColor = match($agenda->badge_color) {
            'royal' => 'bg-royal-blue text-on-royal-blue',
            'teal' => 'bg-teal-deep text-on-teal-deep',
            'gold' => 'bg-gold-accent text-on-gold-accent',
            default => 'bg-primary-navy text-on-primary-navy',
          };
        @endphp
        <article class="rounded-xl bg-light-surface border border-light-outline-variant/60 p-6 shadow-sm flex flex-col sm:flex-row items-start sm:items-center gap-6">
          <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-xl {{ $boxColor }}">
            <span class="font-headline text-headline-md tabular-nums">{{ $agenda->event_date->format('d') }}</span>
            <span class="font-label text-label-sm uppercase">{{ $agenda->event_date->translatedFormat('M') }}</span>
          </div>
          <div class="flex-1">
            <span class="rounded-full px-3 py-0.5 font-label text-label-sm {{ $agenda->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $agenda->category?->name }}</span>
            <h2 class="font-title text-title-md text-primary-navy mt-1">{{ $agenda->title }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $agenda->time_label }} • {{ $agenda->location }}</p>
            @if($agenda->description)
              <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $agenda->description }}</p>
            @endif
          </div>
        </article>
      @empty
        <x-empty-state icon="event" title="Belum Ada Agenda Kegiatan" />
      @endforelse

      <div class="mt-4">{{ $agendas->links() }}</div>
    </div>
  </section>
@endsection
