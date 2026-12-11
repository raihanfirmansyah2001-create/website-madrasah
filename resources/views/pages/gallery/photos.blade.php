@extends('layouts.public')

@section('title', 'Galeri Foto — Madrasah Al-Hikmah')

@section('content')
  <section class="bg-gradient-to-br from-light-blue via-light-surface to-primary-95 py-12 lg:py-16 border-b border-light-outline-variant/40">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">DOKUMENTASI VISUAL</span>
        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy mt-2">Galeri Foto Madrasah</h1>
      </div>
      <a href="{{ route('gallery.videos') }}" class="inline-flex items-center gap-2 rounded-full bg-primary-navy px-5 py-2.5 font-label text-label-lg text-on-primary-navy hover:bg-royal-blue transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">smart_display</span>
        <span>Lihat Galeri Video</span>
      </a>
    </div>
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-wrap gap-2 mt-6">
      <a href="{{ route('gallery.photos') }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ empty($catSlug) ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">Semua</a>
      @foreach($categories as $cat)
        <a href="{{ route('gallery.photos', ['kategori' => $cat->slug]) }}" class="rounded-full px-4 py-1.5 font-label text-label-sm {{ $catSlug === $cat->slug ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy' }}">{{ $cat->name }}</a>
      @endforeach
    </div>
  </section>

  <section class="py-section-sm lg:py-section-lg bg-light-surface" x-data="{ lightboxOpen: false, activeImg: '', activeTitle: '', activeCaption: '' }" @keydown.escape.window="lightboxOpen = false">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      @if($photos->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($photos as $photo)
            <figure class="group rounded-xl overflow-hidden bg-light-surface-container-low border border-light-outline-variant/50 shadow-sm">
              <button type="button" @click="activeImg = '{{ $photo->image_url }}'; activeTitle = @js($photo->title); activeCaption = @js($photo->caption ?: $photo->category?->name); lightboxOpen = true" class="w-full block overflow-hidden text-left">
                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-surface-enter">
              </button>
              <figcaption class="p-4">
                <p class="font-title text-title-md text-primary-navy">{{ $photo->title }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $photo->caption ?: $photo->category?->name }}</p>
              </figcaption>
            </figure>
          @endforeach
        </div>
        <div class="mt-8">{{ $photos->links() }}</div>
      @else
        <x-empty-state icon="photo_library" title="Belum Ada Foto Galeri" />
      @endif
    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightboxOpen" x-cloak @click.self="lightboxOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-primary-10/80 backdrop-blur-sm p-4">
      <div class="w-full max-w-4xl rounded-2xl bg-light-surface overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between px-5 py-3 border-b border-light-outline-variant/50">
          <div>
            <h2 class="font-title text-title-md text-primary-navy" x-text="activeTitle"></h2>
            <p class="font-body text-body-md text-light-on-surface-variant" x-text="activeCaption"></p>
          </div>
          <button type="button" @click="lightboxOpen = false" aria-label="Tutup foto" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-light-blue text-primary-navy hover:bg-primary-90">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>
        <div class="bg-primary-10 flex items-center justify-center max-h-[75vh]">
          <img :src="activeImg" :alt="activeTitle" class="max-h-[75vh] w-auto object-contain">
        </div>
      </div>
    </div>
  </section>
@endsection
