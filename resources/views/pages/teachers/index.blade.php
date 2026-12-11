@extends('layouts.public')

@section('title', 'Guru & Tenaga Kependidikan — Madrasah Al-Hikmah')

@section('content')
  <x-page-banner
    eyebrow="PENDIDIK & TENAGA KEPENDIDIKAN"
    title="Guru & Tenaga Kependidikan"
    subtitle="Pendidik profesional, bersertifikasi, dan berdedikasi membimbing siswa dalam ilmu serta akhlak."
    :breadcrumbs="[['label' => 'Guru & Tendik']]"
  >
    <div class="flex flex-wrap gap-2 mt-6">
      <a href="{{ route('teachers') }}" class="rounded-full px-4 py-2 font-label text-label-sm {{ empty($category) ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy hover:bg-light-blue' }}">Semua</a>
      <a href="{{ route('teachers', ['kategori' => 'pimpinan']) }}" class="rounded-full px-4 py-2 font-label text-label-sm {{ $category === 'pimpinan' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy hover:bg-light-blue' }}">Pimpinan</a>
      <a href="{{ route('teachers', ['kategori' => 'guru']) }}" class="rounded-full px-4 py-2 font-label text-label-sm {{ $category === 'guru' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy hover:bg-light-blue' }}">Guru</a>
      <a href="{{ route('teachers', ['kategori' => 'tendik']) }}" class="rounded-full px-4 py-2 font-label text-label-sm {{ $category === 'tendik' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-surface border border-light-outline-variant text-primary-navy hover:bg-light-blue' }}">Tenaga Kependidikan</a>
    </div>
  </x-page-banner>

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      @if($teachers->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($teachers as $teacher)
            <article class="rounded-xl bg-light-surface border border-light-outline-variant/60 p-6 shadow-sm flex flex-col items-center text-center gap-4">
              <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->full_name }}" class="h-28 w-28 rounded-full object-cover border-4 border-light-blue">
              <div>
                <h2 class="font-title text-title-md text-primary-navy">{{ $teacher->full_name }}</h2>
                <p class="font-label text-label-sm {{ $teacher->category === 'pimpinan' ? 'text-teal-deep' : 'text-royal-blue' }} mt-1">{{ $teacher->position }}</p>
                @if($teacher->specialization)
                  <p class="font-body text-body-md text-light-on-surface-variant mt-2">{{ $teacher->specialization }}</p>
                @endif
              </div>
            </article>
          @endforeach
        </div>
        <div class="mt-8">{{ $teachers->links() }}</div>
      @else
        <x-empty-state icon="groups" title="Belum Ada Data Pendidik" />
      @endif
    </div>
  </section>
@endsection
