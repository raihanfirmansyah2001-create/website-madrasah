@extends('layouts.public')

@section('title', 'Beranda — ' . ($settings['school_name'] ?? 'Madrasah Al-Hikmah') . ' | ' . ($settings['school_tagline'] ?? 'Berilmu, Berakhlak, Berprestasi'))

@section('content')
  <!-- B. HERO SECTION -->
  <section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-light-blue via-light-surface to-primary-95 pt-12 pb-24 lg:pt-20 lg:pb-28">
    <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-royal-blue/10 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute top-1/3 right-0 h-96 w-96 rounded-full bg-teal/10 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute top-16 left-1/2 h-5 w-5 rounded-full bg-royal-blue/25" aria-hidden="true"></div>
    <div class="pointer-events-none absolute bottom-24 left-12 h-8 w-8 rounded-full border-2 border-royal-blue/25" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-12">
        <!-- Left Content -->
        <div class="lg:col-span-6 flex flex-col items-start gap-6">
          <span class="inline-flex items-center gap-2 rounded-full bg-light-surface/90 backdrop-blur-sm border border-primary-90 px-4 py-1.5 text-primary-navy shadow-sm">
            <span class="inline-block h-2 w-2 rounded-full bg-teal" aria-hidden="true"></span>
            <span class="font-label text-label-sm">{{ $settings['hero_badge'] ?? 'Selamat Datang di Website Resmi Madrasah' }}</span>
          </span>

          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy text-balance">
            {{ $settings['hero_title'] ?? 'Membangun Generasi Islami, Cerdas, dan Berprestasi' }}
          </h1>

          <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
            {{ $settings['hero_subtitle'] ?? 'Madrasah berkomitmen menghadirkan pendidikan berkualitas yang memadukan ilmu pengetahuan, nilai-nilai keislaman, pembentukan karakter, dan keterampilan untuk masa depan.' }}
          </p>

          <div class="flex flex-wrap items-center gap-4 pt-1">
            <a href="{{ route('academic') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-royal-blue px-7 py-3.5 text-on-royal-blue font-label shadow-[0_10px_25px_-5px_rgba(37,99,235,0.4)] hover:bg-primary-navy transition-colors duration-state-change">
              <span class="text-label-lg">Jelajahi Madrasah</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">explore</span>
            </a>

            <a href="{{ route('profile') }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-light-outline-variant bg-light-surface/90 backdrop-blur-sm px-6 py-3.5 text-primary-navy font-label hover:bg-light-blue transition-colors duration-state-change">
              <span class="material-symbols-outlined text-royal-blue" aria-hidden="true">play_circle</span>
              <span class="text-label-lg">Profil Madrasah</span>
            </a>
          </div>

          <div class="flex items-center gap-3 pt-2">
            <span class="h-px w-8 bg-gold-accent" aria-hidden="true"></span>
            <span class="font-title text-title-md italic text-primary-navy/80">{{ $settings['school_motto'] ?? 'Ilmu, Iman, Amal' }}</span>
          </div>
        </div>

        <!-- Right Content: Hero Photography -->
        <div class="lg:col-span-6 relative">
          <div class="relative rounded-2xl bg-light-surface/70 backdrop-blur-md p-3 shadow-[0_24px_60px_-12px_rgba(18,59,131,0.2)] border border-light-surface">
            @php
              $heroImg = $settings['hero_image'] ?? 'images/seed/hero-students.jpg';
              $heroSrc = str_starts_with($heroImg, 'images/') ? asset($heroImg) : asset('storage/' . ltrim($heroImg, '/'));
            @endphp
            <img src="{{ $heroSrc }}" fetchpriority="high" alt="Siswa dan siswi {{ $settings['school_name'] ?? 'Madrasah Al-Hikmah' }}" class="w-full h-80 sm:h-[430px] object-cover rounded-xl">

            <div class="hidden sm:flex items-center gap-3 rounded-xl bg-light-surface/95 backdrop-blur-md px-4 py-3 shadow-lg border border-light-outline-variant/40 absolute -bottom-5 left-6">
              <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gold-soft text-on-gold-soft">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified</span>
              </div>
              <div>
                <p class="font-label text-label-lg text-primary-navy">{{ $settings['accreditation'] ?? 'Terakreditasi A (Unggul)' }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['curriculum_name'] ?? 'Kurikulum Merdeka & Tahfidz' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- C. FEATURE HIGHLIGHT CARDS -->
  <section aria-label="Keunggulan Madrasah" class="relative z-20 -mt-12 pb-section-sm lg:pb-section-lg">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        <article class="h-full rounded-xl bg-light-surface/90 backdrop-blur-md p-6 border border-light-outline-variant/50 shadow-[0_12px_36px_-8px_rgba(18,59,131,0.12)] flex flex-col gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-light-blue text-royal-blue">
            <span class="material-symbols-outlined">menu_book</span>
          </div>
          <h2 class="font-title text-title-md text-primary-navy">Pendidikan Berkualitas</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Pembelajaran unggul untuk masa depan gemilang.</p>
        </article>

        <article class="h-full rounded-xl bg-light-surface/90 backdrop-blur-md p-6 border border-light-outline-variant/50 shadow-[0_12px_36px_-8px_rgba(18,59,131,0.12)] flex flex-col gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-tertiary-95 text-teal-deep">
            <span class="material-symbols-outlined">groups</span>
          </div>
          <h2 class="font-title text-title-md text-primary-navy">Guru Profesional</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Didampingi pendidik berpengalaman dan inspiratif.</p>
        </article>

        <article class="h-full rounded-xl bg-light-surface/90 backdrop-blur-md p-6 border border-light-outline-variant/50 shadow-[0_12px_36px_-8px_rgba(18,59,131,0.12)] flex flex-col gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gold-soft text-on-gold-soft">
            <span class="material-symbols-outlined">emoji_events</span>
          </div>
          <h2 class="font-title text-title-md text-primary-navy">Prestasi Madrasah</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Mendorong siswa meraih prestasi akademik dan non-akademik.</p>
        </article>

        <article class="h-full rounded-xl bg-light-surface/90 backdrop-blur-md p-6 border border-light-outline-variant/50 shadow-[0_12px_36px_-8px_rgba(18,59,131,0.12)] flex flex-col gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-90 text-primary-navy">
            <span class="material-symbols-outlined">account_balance</span>
          </div>
          <h2 class="font-title text-title-md text-primary-navy">Fasilitas Modern</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Lingkungan belajar nyaman, aman, dan Islami.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- D. ABOUT MADRASAH SECTION -->
  <section id="tentang" class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-14">
        <div class="lg:col-span-6 relative">
          <div class="relative rounded-2xl overflow-hidden shadow-[0_20px_50px_-12px_rgba(18,59,131,0.16)]">
            @php
              $aboutImg = $settings['about_image'] ?? 'images/seed/campus-building.jpg';
              $aboutSrc = str_starts_with($aboutImg, 'images/') ? asset($aboutImg) : asset('storage/' . ltrim($aboutImg, '/'));
            @endphp
            <img src="{{ $aboutSrc }}" alt="Gedung utama {{ $settings['school_name'] ?? 'Madrasah Al-Hikmah' }}" class="w-full h-80 sm:h-[420px] object-cover">
            <div class="absolute bottom-4 left-4 right-4 sm:right-auto inline-flex items-center gap-2.5 rounded-xl bg-light-surface/95 backdrop-blur-md px-4 py-2.5 shadow-md">
              <span class="material-symbols-outlined text-royal-blue" aria-hidden="true">location_on</span>
              <span class="font-label text-label-lg text-primary-navy">{{ $settings['address_short'] ?? 'Jl. Pendidikan Islam No. 45, Yogyakarta' }}</span>
            </div>
          </div>
        </div>

        <div class="lg:col-span-6 flex flex-col gap-6">
          <div class="flex flex-col gap-3">
            <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">TENTANG MADRASAH KAMI</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy text-balance">
              {{ $settings['about_title'] ?? 'Membangun Karakter Melalui Pendidikan Islami' }}
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
              {{ $settings['about_description'] ?? 'Madrasah kami berkomitmen memberikan pendidikan berkualitas dengan mengintegrasikan keunggulan akademik, nilai-nilai Islam, pembentukan akhlak mulia, serta pengembangan potensi peserta didik.' }}
            </p>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-4">
              <p class="font-headline text-headline-md text-primary-navy tabular-nums">{{ $settings['stat_experience_value'] ?? '25+' }}</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['stat_experience_label'] ?? 'Tahun Pengalaman' }}</p>
            </div>
            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-4">
              <p class="font-headline text-headline-md text-royal-blue tabular-nums">{{ $settings['stat_students_value'] ?? '1.200+' }}</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['stat_students_label'] ?? 'Peserta Didik' }}</p>
            </div>
            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-4">
              <p class="font-headline text-headline-md text-teal-deep tabular-nums">{{ $settings['stat_teachers_value'] ?? '50+' }}</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['stat_teachers_label'] ?? 'Guru dan Tenaga Kependidikan' }}</p>
            </div>
            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-4">
              <p class="font-headline text-headline-md text-primary-navy tabular-nums">{{ $settings['stat_commitment_value'] ?? '100%' }}</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['stat_commitment_label'] ?? 'Komitmen Pengembangan Karakter' }}</p>
            </div>
          </div>

          <div>
            <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded-full bg-primary-navy px-6 py-3 text-on-primary-navy font-label hover:bg-royal-blue transition-colors duration-state-change">
              <span class="text-label-lg">Selengkapnya</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- E. PROGRAM AKADEMIK -->
  <section id="program" class="py-section-sm lg:py-section-lg bg-light-surface-container-low">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <div class="max-w-2xl flex flex-col gap-2">
          <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">PROGRAM PENDIDIKAN</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy">Jelajahi Program Akademik Kami</h2>
        </div>
        <a href="{{ route('academic') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy transition-colors">
          <span>Lihat Semua Program</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @foreach($programs as $program)
          @php
            $themeClass = match($program->icon_theme) {
              'teal' => 'bg-tertiary-95 text-teal-deep',
              'navy' => 'bg-primary-90 text-primary-navy',
              'gold' => 'bg-gold-soft text-on-gold-soft',
              default => 'bg-light-blue text-royal-blue',
            };
          @endphp
          <article class="h-full flex flex-col justify-between rounded-xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-[0_8px_24px_-6px_rgba(18,59,131,0.08)]">
            <div class="flex flex-col gap-3">
              <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $themeClass }}">
                <span class="material-symbols-outlined">{{ $program->icon_name }}</span>
              </div>
              <h3 class="font-title text-title-md text-primary-navy">{{ $program->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->short_description }}</p>
            </div>
            <footer class="pt-5 mt-5 border-t border-light-outline-variant/40">
              <a href="{{ route('academic') }}#{{ $program->slug }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy transition-colors">
                <span>Pelajari Lebih Lanjut</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </footer>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- F. LATEST ANNOUNCEMENTS -->
  <section id="pengumuman" class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">PAPAN INFORMASI</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy">Informasi & Pengumuman</h2>
        </div>
        <a href="{{ route('announcements') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy transition-colors">
          <span>Lihat Semua</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="rounded-2xl bg-light-surface-container border border-light-outline-variant/50 p-6 lg:p-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          @forelse($announcements as $ann)
            <a href="{{ route('announcements') }}" class="h-full flex flex-col justify-between rounded-xl bg-light-surface p-6 border border-light-outline-variant/50 shadow-sm hover:-translate-y-0.5 transition-transform duration-state-change">
              <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                  <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $ann->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $ann->category?->name }}</span>
                  <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $ann->published_date?->translatedFormat('d M Y') }}</span>
                </div>
                <h3 class="font-title text-title-md text-primary-navy">{{ $ann->title }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $ann->summary }}</p>
              </div>
              <div class="pt-4 mt-4 flex items-center justify-end text-royal-blue">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
              </div>
            </a>
          @empty
            <div class="md:col-span-3 text-center py-6 font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman aktif.</div>
          @endforelse
        </div>
      </div>
    </div>
  </section>

  <!-- G. NEWS AND ACTIVITIES -->
  <section id="berita" class="py-section-sm lg:py-section-lg bg-light-surface-container-low">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">KABAR MADRASAH</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy">Berita & Kegiatan Terbaru</h2>
        </div>
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy transition-colors">
          <span>Semua Berita</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        @forelse($posts as $post)
          <article class="h-full flex flex-col justify-between rounded-xl overflow-hidden bg-light-surface border border-light-outline-variant/60 shadow-[0_10px_28px_-8px_rgba(18,59,131,0.1)]">
            <div>
              <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-52 object-cover">
              <div class="p-6 flex flex-col gap-3">
                <div class="flex items-center gap-3">
                  <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $post->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $post->category?->name }}</span>
                  <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                </div>
                <h3 class="font-title text-title-md text-primary-navy">{{ $post->title }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $post->excerpt }}</p>
              </div>
            </div>
            <div class="px-6 pb-6">
              <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-royal-blue hover:text-primary-navy transition-colors">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </article>
        @empty
          <div class="md:col-span-3 text-center py-6 font-body text-body-md text-light-on-surface-variant">Belum ada artikel berita terbit.</div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- H. GALLERY -->
  <section id="galeri" class="py-section-sm lg:py-section-lg bg-light-surface" x-data="{ activeFilter: 'semua' }">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">DOKUMENTASI KEGIATAN</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-primary-navy">Galeri Madrasah</h2>
        </div>

        <!-- Interactive Filter Pills -->
        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter kategori galeri">
          <button type="button" @click="activeFilter = 'semua'" :class="activeFilter === 'semua' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-blue text-primary-navy hover:bg-primary-90'" class="rounded-full px-4 py-2 font-label text-label-sm transition-colors">Semua</button>
          @foreach($galleryCategories as $gCat)
            <button type="button" @click="activeFilter = '{{ $gCat->slug }}'" :class="activeFilter === '{{ $gCat->slug }}' ? 'bg-royal-blue text-on-royal-blue' : 'bg-light-blue text-primary-navy hover:bg-primary-90'" class="rounded-full px-4 py-2 font-label text-label-sm transition-colors">{{ $gCat->name }}</button>
          @endforeach
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($galleryPhotos as $photo)
          @php $catSlug = $photo->category?->slug ?? 'umum'; @endphp
          <figure x-show="activeFilter === 'semua' || activeFilter === '{{ $catSlug }}'" class="group relative overflow-hidden rounded-xl bg-light-surface-container shadow-sm">
            <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-surface-enter">
            <figcaption class="p-4 bg-light-surface border-t border-light-outline-variant/40">
              <p class="font-title text-title-md text-primary-navy">{{ $photo->title }}</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $photo->caption ?: $photo->category?->name }}</p>
            </figcaption>
          </figure>
        @endforeach
      </div>

      <div class="mt-8 text-center">
        <a href="{{ route('gallery.photos') }}" class="inline-flex items-center gap-2 rounded-full border border-light-outline-variant bg-light-surface px-6 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">
          <span>Lihat Semua Dokumentasi Foto & Video</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>
    </div>
  </section>

  <!-- I. CALL TO ACTION / PPDB -->
  <section id="ppdb" class="py-section-sm lg:py-section-lg bg-light-surface-container-low">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
      <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-navy to-royal-blue px-8 py-12 lg:px-14 lg:py-16 shadow-[0_24px_60px_-15px_rgba(18,59,131,0.35)]">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-on-primary-navy/10 blur-2xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-10 -bottom-16 h-56 w-56 rounded-full bg-teal/20 blur-2xl" aria-hidden="true"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
          <div class="max-w-2xl flex flex-col gap-3">
            <span class="inline-flex w-fit items-center rounded-full bg-primary-10/60 border border-on-primary-navy/20 px-3.5 py-1 font-label text-label-sm text-on-primary-navy">
              Penerimaan Peserta Didik Baru {{ $activePpdbPeriod?->academic_year ?? '2026/2027' }}
            </span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary-navy text-balance">
              Bergabunglah Bersama Keluarga Besar Madrasah Kami
            </h2>
            <p class="font-body text-body-lg text-primary-90 text-pretty">
              Mulai perjalanan pendidikan terbaik dengan lingkungan Islami, guru profesional, dan program unggulan.
            </p>
          </div>
          <div class="shrink-0">
            <a href="{{ route('ppdb.register') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-gold-accent px-8 py-4 text-on-gold-accent font-label shadow-lg hover:bg-gold-soft transition-colors duration-state-change">
              <span class="text-label-lg">Daftar PPDB Sekarang</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
