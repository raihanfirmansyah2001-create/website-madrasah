@extends('layouts.public')

@section('title', 'Pusat Dokumen Resmi — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="UNDUHAN & EDARAN"
    title="Pusat Dokumen Resmi"
    subtitle="Unduh brosur PPDB, kalender pendidikan, buku saku tata tertib, dan dokumen resmi madrasah."
    :breadcrumbs="[['label' => 'Dokumen Resmi']]"
  >
    <div class="flex flex-wrap gap-2 mt-6">
      <a href="{{ route('documents.index') }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ empty($catSlug) ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Semua</a>
      @foreach($categories as $cat)
        <a href="{{ route('documents.index', ['kategori' => $cat->slug]) }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $catSlug === $cat->slug ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">{{ $cat->name }}</a>
      @endforeach
    </div>
  </x-page-banner>

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-5xl mx-auto px-gutter-md sm:px-page-margin flex flex-col gap-4">
      @forelse($documents as $doc)
        <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-light-blue text-royal-blue">
              <span class="material-symbols-outlined">description</span>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full px-3 py-0.5 font-label text-label-sm {{ $doc->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $doc->category?->name }}</span>
                <span class="font-label text-label-sm text-light-on-surface-variant uppercase">{{ $doc->file_ext }} • {{ $doc->file_size_kb }} KB</span>
              </div>
              <h2 class="font-title text-title-md text-primary-navy mt-1">{{ $doc->title }}</h2>
              @if($doc->description)
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $doc->description }}</p>
              @endif
            </div>
          </div>
          <a href="{{ route('documents.download', $doc) }}" class="shrink-0 inline-flex items-center gap-2 rounded-full bg-royal-blue px-5 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>
            <span>Unduh</span>
          </a>
        </article>
      @empty
        <x-empty-state icon="description" title="Belum Ada Dokumen" />
      @endforelse
      <div class="mt-4">{{ $documents->links() }}</div>
    </div>
  </section>
@endsection
