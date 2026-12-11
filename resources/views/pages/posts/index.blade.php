@extends('layouts.public')

@section('title', 'Berita dan Artikel — Madrasah Al-Hikmah')

@section('content')
  <section class="bg-gradient-to-br from-light-blue via-light-surface to-primary-95 py-12 lg:py-16 border-b border-light-outline-variant/40">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">KABAR & LITERASI</span>
        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy mt-2">Berita dan Artikel Madrasah</h1>
      </div>
      <form action="{{ route('posts.index') }}" method="GET" class="w-full md:w-80 relative">
        @if($catSlug)<input type="hidden" name="kategori" value="{{ $catSlug }}">@endif
        <span class="material-symbols-outlined absolute left-3.5 top-2.5 text-light-on-surface-variant" aria-hidden="true">search</span>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari berita atau artikel..." class="w-full rounded-full border border-light-outline-variant bg-light-surface pl-11 pr-4 py-2.5 font-body text-body-md text-light-on-surface">
      </form>
    </div>
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-wrap gap-2 mt-6">
      <a href="{{ route('posts.index') }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ empty($catSlug) ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Semua</a>
      @foreach($categories as $cat)
        <a href="{{ route('posts.index', ['kategori' => $cat->slug, 'q' => $q]) }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $catSlug === $cat->slug ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">{{ $cat->name }}</a>
      @endforeach
    </div>
  </section>

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      @if($posts->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach($posts as $post)
            <article class="rounded-xl overflow-hidden bg-light-surface border border-light-outline-variant/60 shadow-sm flex flex-col justify-between">
              <div>
                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-52 object-cover">
                <div class="p-6 flex flex-col gap-3">
                  <div class="flex items-center gap-3">
                    <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $post->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $post->category?->name }}</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                  </div>
                  <h2 class="font-title text-title-md text-primary-navy">{{ $post->title }}</h2>
                  <p class="font-body text-body-md text-light-on-surface-variant">{{ $post->excerpt }}</p>
                </div>
              </div>
              <div class="px-6 pb-6">
                <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy">
                  <span>Baca Selengkapnya</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </article>
          @endforeach
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
      @else
        <x-empty-state icon="newspaper" title="Artikel Tidak Ditemukan" description="Tidak ada berita yang sesuai dengan kata kunci atau kategori yang dipilih." />
      @endif
    </div>
  </section>
@endsection
