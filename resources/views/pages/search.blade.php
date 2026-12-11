@extends('layouts.public')

@section('title', 'Pencarian Informasi — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="PENCARIAN GLOBAL"
    title="Hasil Pencarian Informasi"
    :subtitle="$q !== '' ? 'Menampilkan hasil pencarian untuk: ' . $q : 'Masukkan kata kunci untuk mencari berita, pengumuman, program akademik, atau guru.'"
    :breadcrumbs="[['label' => 'Pencarian']]"
  >
    <form action="{{ route('search') }}" method="GET" class="mt-6 max-w-xl flex gap-2">
      <input type="search" name="q" value="{{ $q }}" placeholder="Cari berita, pengumuman, program, atau guru..." class="flex-1 rounded-full border border-light-outline-variant bg-light-surface px-5 py-2.5 font-body text-body-md">
      <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Cari</button>
    </form>
  </x-page-banner>

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin flex flex-col gap-10">
      @if($q === '')
        <x-empty-state icon="search" title="Mulai Pencarian" description="Ketikkan kata kunci pada kolom pencarian di atas." />
      @elseif($posts->isEmpty() && $announcements->isEmpty() && $programs->isEmpty() && $teachers->isEmpty())
        <x-empty-state icon="search_off" title="Hasil Tidak Ditemukan" :description="'Tidak ditemukan informasi yang cocok dengan kata kunci: ' . $q" />
      @else
        @if($posts->isNotEmpty())
          <div>
            <h2 class="font-headline text-headline-md text-primary-navy mb-4">Berita & Artikel ({{ $posts->count() }})</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              @foreach($posts as $post)
                <a href="{{ route('posts.show', $post->slug) }}" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-5 hover:border-royal-blue">
                  <span class="font-label text-label-sm text-royal-blue">{{ $post->category?->name }}</span>
                  <h3 class="font-title text-title-md text-primary-navy mt-1">{{ $post->title }}</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $post->excerpt }}</p>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        @if($announcements->isNotEmpty())
          <div>
            <h2 class="font-headline text-headline-md text-primary-navy mb-4">Pengumuman ({{ $announcements->count() }})</h2>
            <div class="flex flex-col gap-3">
              @foreach($announcements as $ann)
                <a href="{{ route('announcements') }}" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-5 hover:border-royal-blue">
                  <h3 class="font-title text-title-md text-primary-navy">{{ $ann->title }}</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $ann->summary }}</p>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        @if($programs->isNotEmpty())
          <div>
            <h2 class="font-headline text-headline-md text-primary-navy mb-4">Program Akademik ({{ $programs->count() }})</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              @foreach($programs as $prog)
                <a href="{{ route('academic') }}#{{ $prog->slug }}" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-5 hover:border-royal-blue">
                  <h3 class="font-title text-title-md text-primary-navy">{{ $prog->title }}</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $prog->short_description }}</p>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        @if($teachers->isNotEmpty())
          <div>
            <h2 class="font-headline text-headline-md text-primary-navy mb-4">Guru & Tenaga Kependidikan ({{ $teachers->count() }})</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              @foreach($teachers as $teacher)
                <a href="{{ route('teachers') }}" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-5 flex items-center gap-4 hover:border-royal-blue">
                  <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->full_name }}" class="h-14 w-14 rounded-full object-cover">
                  <div>
                    <h3 class="font-title text-title-md text-primary-navy">{{ $teacher->full_name }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $teacher->position }}</p>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif
      @endif
    </div>
  </section>
@endsection
