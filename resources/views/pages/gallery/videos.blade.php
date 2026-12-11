@extends('layouts.public')

@section('title', 'Galeri Video — Madrasah Al-Hikmah')

@section('content')
  <section class="bg-gradient-to-br from-light-blue via-light-surface to-primary-95 py-12 lg:py-16 border-b border-light-outline-variant/40">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">LIPUTAN VIDEO</span>
        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy mt-2">Galeri Video Madrasah</h1>
      </div>
      <a href="{{ route('gallery.photos') }}" class="inline-flex items-center gap-2 rounded-full bg-primary-navy px-5 py-2.5 font-label text-label-lg text-on-primary-navy hover:bg-royal-blue transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">photo_library</span>
        <span>Lihat Galeri Foto</span>
      </a>
    </div>
  </section>

  <section class="py-section-sm lg:py-section-lg bg-light-surface" x-data="{ videoOpen: false, embedUrl: '', videoTitle: '' }" @keydown.escape.window="videoOpen = false; embedUrl = ''">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      @if($videos->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach($videos as $video)
            <article class="rounded-xl overflow-hidden bg-light-surface border border-light-outline-variant/60 shadow-sm">
              <button type="button" @click="embedUrl = '{{ $video->embed_url }}'; videoTitle = @js($video->title); videoOpen = true" class="w-full relative block text-left group">
                <img src="{{ $video->image_url }}" alt="{{ $video->title }}" class="w-full h-56 object-cover">
                <div class="absolute inset-0 bg-primary-10/40 group-hover:bg-primary-10/55 transition-colors flex items-center justify-center">
                  <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gold-accent text-on-gold-accent shadow-lg group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-headline-md" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                  </span>
                </div>
              </button>
              <div class="p-5">
                <span class="font-label text-label-sm text-royal-blue tabular-nums">{{ $video->duration_label ?: 'Video Madrasah' }}</span>
                <h2 class="font-title text-title-md text-primary-navy mt-1">{{ $video->title }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $video->caption }}</p>
              </div>
            </article>
          @endforeach
        </div>
        <div class="mt-8">{{ $videos->links() }}</div>
      @else
        <x-empty-state icon="smart_display" title="Belum Ada Video Liputan" />
      @endif
    </div>

    <!-- Video Modal Player -->
    <div x-show="videoOpen" x-cloak @click.self="videoOpen = false; embedUrl = ''" class="fixed inset-0 z-50 flex items-center justify-center bg-primary-10/80 backdrop-blur-sm p-4">
      <div class="w-full max-w-4xl rounded-2xl bg-light-surface overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between px-5 py-3 border-b border-light-outline-variant/50">
          <h2 class="font-title text-title-md text-primary-navy" x-text="videoTitle"></h2>
          <button type="button" @click="videoOpen = false; embedUrl = ''" aria-label="Tutup video" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-light-blue text-primary-navy">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>
        <div class="aspect-video bg-primary-10">
          <iframe x-show="embedUrl" :src="embedUrl" title="Pemutar Video Madrasah" class="w-full h-full" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </section>
@endsection
