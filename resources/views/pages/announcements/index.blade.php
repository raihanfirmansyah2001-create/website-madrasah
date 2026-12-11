@extends('layouts.public')

@section('title', 'Pengumuman — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="PAPAN INFORMASI RESMI"
    title="Pengumuman Madrasah"
    subtitle="Informasi resmi terkait kalender akademik, pendaftaran PPDB, dan edaran orang tua/wali."
    :breadcrumbs="[['label' => 'Pengumuman']]"
  >
    <div class="flex flex-wrap gap-2 mt-6">
      <a href="{{ route('announcements') }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ empty($status) ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Semua</a>
      <a href="{{ route('announcements', ['status' => 'active']) }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $status === 'active' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Edaran Aktif</a>
      <a href="{{ route('announcements', ['status' => 'archived']) }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $status === 'archived' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Arsip</a>
    </div>
  </x-page-banner>

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-5xl mx-auto px-gutter-md sm:px-page-margin flex flex-col gap-5">
      @forelse($announcements as $ann)
        <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex flex-col gap-2">
            <div class="flex items-center gap-3">
              <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $ann->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $ann->category?->name }}</span>
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $ann->published_date?->translatedFormat('d M Y') }}</span>
            </div>
            <h2 class="font-title text-title-md text-primary-navy">{{ $ann->title }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $ann->summary }}</p>
          </div>
          <div class="shrink-0 flex items-center gap-3">
            @if($ann->attachment_url)
              <a href="{{ $ann->attachment_url }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface px-4 py-2 font-label text-label-sm text-primary-navy hover:bg-light-blue">
                <span class="material-symbols-outlined text-body-lg">download</span><span>Edaran</span>
              </a>
            @endif
            @if($ann->cta_url)
              <a href="{{ url($ann->cta_url) }}" class="inline-flex items-center gap-1.5 rounded-full bg-royal-blue px-5 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">
                <span>{{ $ann->cta_label ?: 'Lihat' }}</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            @else
              <span class="font-label text-label-sm {{ $ann->status === 'active' ? 'text-teal-deep' : 'text-light-on-surface-variant' }}">
                {{ $ann->status === 'active' ? 'Edaran Aktif' : 'Arsip' }}
              </span>
            @endif
          </div>
        </article>
      @empty
        <x-empty-state icon="campaign" title="Belum Ada Pengumuman" />
      @endforelse

      <div class="mt-4">{{ $announcements->links() }}</div>
    </div>
  </section>
@endsection
