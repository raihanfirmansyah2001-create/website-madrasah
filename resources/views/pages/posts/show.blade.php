@extends('layouts.public')

@section('title', $post->title . ' — Madrasah Al-Hikmah')
@section('meta_description', $post->meta_description ?: $post->excerpt)

@section('content')
  <section class="py-12 lg:py-16 bg-light-surface">
    <div class="max-w-4xl mx-auto px-gutter-md sm:px-page-margin">
      <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy mb-6">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Daftar Berita</span>
      </a>

      <article class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center gap-3">
          <span class="rounded-full px-3.5 py-1 font-label text-label-sm {{ $post->category?->badgeClasses() ?? 'bg-gold-soft text-on-gold-soft' }}">{{ $post->category?->name }}</span>
          <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
          <span class="font-label text-label-sm text-light-on-surface-variant">Oleh: {{ $post->author_display_name }}</span>
        </div>

        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy text-balance">
          {{ $post->title }}
        </h1>

        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-80 sm:h-[420px] object-cover rounded-2xl shadow-md">

        <div class="prose-madrasah max-w-prose">
          {!! $post->content !!}
        </div>
      </article>

      @if($relatedPosts->isNotEmpty())
        <div class="mt-14 pt-10 border-t border-light-outline-variant/50">
          <h2 class="font-headline text-headline-md text-primary-navy mb-6">Berita Lainnya</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $rel)
              <a href="{{ route('posts.show', $rel->slug) }}" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-4 hover:border-royal-blue transition-colors flex flex-col gap-2">
                <span class="font-label text-label-sm text-royal-blue">{{ $rel->category?->name }}</span>
                <h3 class="font-title text-title-md text-primary-navy">{{ $rel->title }}</h3>
                <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $rel->published_at?->translatedFormat('d M Y') }}</span>
              </a>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
