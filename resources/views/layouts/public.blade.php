<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', ($siteSettings['school_name'] ?? 'Madrasah Al-Hikmah') . ' | ' . ($siteSettings['school_tagline'] ?? 'Berilmu, Berakhlak, Berprestasi'))</title>
  <meta name="description" content="@yield('meta_description', $siteSettings['meta_description'] ?? 'Portal resmi Madrasah Al-Hikmah.')">
  <meta property="og:title" content="@yield('title', $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah')">
  <meta property="og:description" content="@yield('meta_description', $siteSettings['meta_description'] ?? 'Portal resmi Madrasah Al-Hikmah.')">
  <meta property="og:type" content="website">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-royal-blue selection:text-on-royal-blue">
  <div class="min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false, searchOpen: false }" @keydown.escape.window="mobileMenuOpen = false; searchOpen = false">

    <!-- HEADER / NAVIGATION -->
    <header class="sticky top-0 z-50 bg-primary-navy/90 backdrop-blur-md border-b border-on-primary-navy/10 shadow-sm">
      <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin h-20 flex items-center justify-between gap-gutter-md">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
          @if(!empty($siteSettings['school_logo']))
            <img src="{{ asset('storage/' . ltrim($siteSettings['school_logo'], '/')) }}" alt="{{ $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah' }}" class="h-11 w-11 rounded-md object-cover bg-light-surface p-0.5 shadow-sm">
          @else
            <div class="flex h-11 w-11 items-center justify-center rounded-md bg-royal-blue text-on-royal-blue shadow-sm group-hover:bg-gold-accent group-hover:text-on-gold-accent transition-colors duration-state-change">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 3L4 7V12C4 16.97 7.41 21.56 12 22.75C16.59 21.56 20 16.97 20 12V7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
                <path d="M8.5 11.5L12 9.5L15.5 11.5V15.5C14.4 14.9 13.2 14.7 12 15.2C10.8 14.7 9.6 14.9 8.5 15.5V11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"></path>
              </svg>
            </div>
          @endif
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-on-primary-navy leading-tight">{{ $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah' }}</span>
            <span class="font-label text-label-sm text-primary-80">{{ $siteSettings['school_tagline'] ?? 'Berilmu, Berakhlak, Berprestasi' }}</span>
          </div>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-5">
          <a href="{{ route('home') }}" class="font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('home') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">Beranda</a>

          <!-- Dropdown Profil -->
          <div class="relative group">
            <a href="{{ route('profile') }}" class="inline-flex items-center gap-1 font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('profile', 'vision-mission', 'history', 'organization', 'facilities') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">
              <span>Profil</span>
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">expand_more</span>
            </a>
            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 absolute left-0 top-full pt-3 w-56 transition-opacity duration-surface-enter">
              <div class="rounded-lg bg-light-surface p-2 shadow-lg border border-light-outline-variant/50 flex flex-col gap-1">
                <a href="{{ route('profile') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Profil Madrasah</a>
                <a href="{{ route('vision-mission') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Visi, Misi & Nilai Inti</a>
                <a href="{{ route('history') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Sejarah Madrasah</a>
                <a href="{{ route('organization') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Struktur Organisasi</a>
                <a href="{{ route('facilities') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Fasilitas Madrasah</a>
              </div>
            </div>
          </div>

          <!-- Dropdown Akademik -->
          <div class="relative group">
            <a href="{{ route('academic') }}" class="inline-flex items-center gap-1 font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('academic') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">
              <span>Akademik</span>
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">expand_more</span>
            </a>
            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 absolute left-0 top-full pt-3 w-64 transition-opacity duration-surface-enter">
              <div class="rounded-lg bg-light-surface p-2 shadow-lg border border-light-outline-variant/50 flex flex-col gap-1">
                <a href="{{ route('academic') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Semua Program Akademik</a>
                @foreach($navPrograms ?? [] as $prog)
                  <a href="{{ route('academic') }}#{{ $prog->slug }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">{{ $prog->title }}</a>
                @endforeach
              </div>
            </div>
          </div>

          <a href="{{ route('teachers') }}" class="font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('teachers') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">Guru & Tendik</a>

          <!-- Dropdown Informasi (Berita, Pengumuman, Agenda, Dokumen) -->
          <div class="relative group">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('posts.*', 'announcements', 'agendas', 'documents.*') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">
              <span>Informasi</span>
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">expand_more</span>
            </a>
            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 absolute left-0 top-full pt-3 w-56 transition-opacity duration-surface-enter">
              <div class="rounded-lg bg-light-surface p-2 shadow-lg border border-light-outline-variant/50 flex flex-col gap-1">
                <a href="{{ route('posts.index') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Berita & Artikel</a>
                <a href="{{ route('announcements') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Pengumuman Resmi</a>
                <a href="{{ route('agendas') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Agenda Kegiatan</a>
                <a href="{{ route('documents.index') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Dokumen & Unduhan</a>
              </div>
            </div>
          </div>

          <!-- Dropdown Galeri -->
          <div class="relative group">
            <a href="{{ route('gallery.photos') }}" class="inline-flex items-center gap-1 font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('gallery.*') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">
              <span>Galeri</span>
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">expand_more</span>
            </a>
            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 absolute left-0 top-full pt-3 w-48 transition-opacity duration-surface-enter">
              <div class="rounded-lg bg-light-surface p-2 shadow-lg border border-light-outline-variant/50 flex flex-col gap-1">
                <a href="{{ route('gallery.photos') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Galeri Foto</a>
                <a href="{{ route('gallery.videos') }}" class="rounded-sm px-3 py-2 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Galeri Video</a>
              </div>
            </div>
          </div>

          <a href="{{ route('contact') }}" class="font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('contact') ? 'text-on-primary-navy border-b-2 border-gold-accent pb-1' : 'text-primary-90 hover:text-on-primary-navy' }}">Kontak</a>
        </nav>

        <!-- Right: Search + PPDB CTA + Mobile Menu -->
        <div class="flex items-center gap-3 shrink-0 min-w-0">
          <button type="button" @click="searchOpen = !searchOpen; if(searchOpen) $nextTick(() => $refs.globalSearchInput.focus())" aria-label="Cari informasi madrasah" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-on-primary-navy/10 text-on-primary-navy hover:bg-on-primary-navy/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined">search</span>
          </button>

          <a href="{{ route('ppdb.register') }}" class="hidden sm:inline-flex h-10 items-center justify-center gap-2 rounded-full bg-gold-accent px-5 text-on-gold-accent font-label shadow-md hover:bg-gold-soft transition-colors duration-state-change">
            <span class="text-label-lg">PPDB Online</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>

          <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen" aria-label="Buka menu navigasi" class="xl:hidden inline-flex h-10 w-10 items-center justify-center rounded-md bg-on-primary-navy/10 text-on-primary-navy hover:bg-on-primary-navy/20 transition-colors">
            <span class="material-symbols-outlined" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
          </button>
        </div>
      </div>

      <!-- Expandable Global Search Bar -->
      <div x-show="searchOpen" x-cloak class="border-t border-on-primary-navy/10 bg-primary-20/95 backdrop-blur-md">
        <form action="{{ route('search') }}" method="GET" class="max-w-7xl mx-auto px-page-margin py-3 flex items-center gap-3">
          <span class="material-symbols-outlined text-primary-80" aria-hidden="true">search</span>
          <input x-ref="globalSearchInput" type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita, pengumuman, program akademik, atau nama guru..." class="w-full bg-transparent border-0 text-on-primary-navy placeholder:text-primary-80 focus:ring-0 font-body text-body-md">
          <button type="submit" class="rounded-full bg-royal-blue px-4 py-1.5 font-label text-label-sm text-on-royal-blue hover:bg-gold-accent hover:text-on-gold-accent transition-colors">Cari</button>
          <button type="button" @click="searchOpen = false" aria-label="Tutup pencarian" class="text-primary-80 hover:text-on-primary-navy">
            <span class="material-symbols-outlined">close</span>
          </button>
        </form>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div x-show="mobileMenuOpen" x-cloak class="xl:hidden border-t border-on-primary-navy/10 bg-primary-navy px-page-margin py-4 max-h-[80vh] overflow-y-auto">
        <nav aria-label="Navigasi Mobile" class="flex flex-col gap-1.5">
          <a href="{{ route('home') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-on-primary-navy hover:bg-primary-20">Beranda</a>
          <a href="{{ route('profile') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Profil Madrasah</a>
          <a href="{{ route('vision-mission') }}" class="rounded-sm px-6 py-2 font-body text-body-md text-primary-80 hover:bg-primary-20">Visi, Misi & Nilai Inti</a>
          <a href="{{ route('history') }}" class="rounded-sm px-6 py-2 font-body text-body-md text-primary-80 hover:bg-primary-20">Sejarah Madrasah</a>
          <a href="{{ route('organization') }}" class="rounded-sm px-6 py-2 font-body text-body-md text-primary-80 hover:bg-primary-20">Struktur Organisasi</a>
          <a href="{{ route('facilities') }}" class="rounded-sm px-6 py-2 font-body text-body-md text-primary-80 hover:bg-primary-20">Fasilitas Madrasah</a>
          <a href="{{ route('academic') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Program Akademik</a>
          <a href="{{ route('teachers') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Guru & Tenaga Kependidikan</a>
          <a href="{{ route('posts.index') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Berita & Artikel</a>
          <a href="{{ route('announcements') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Pengumuman Resmi</a>
          <a href="{{ route('agendas') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Agenda Kegiatan</a>
          <a href="{{ route('documents.index') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Dokumen & Unduhan</a>
          <a href="{{ route('gallery.photos') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Galeri Foto</a>
          <a href="{{ route('gallery.videos') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Galeri Video</a>
          <a href="{{ route('contact') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Kontak & Lokasi</a>
          <a href="{{ route('ppdb.check-status') }}" class="rounded-sm px-3 py-2.5 font-label text-label-lg text-primary-90 hover:bg-primary-20">Cek Status PPDB</a>
          <a href="{{ route('ppdb.register') }}" class="mt-2 inline-flex items-center justify-center gap-2 rounded-full bg-gold-accent px-5 py-3 text-on-gold-accent font-label text-label-lg">
            <span>PPDB Online</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </nav>
      </div>
    </header>

    <main class="flex-1">
      @yield('content')
    </main>

    <!-- UNIFIED 4-COLUMN PUBLIC FOOTER -->
    <footer id="kontak" class="bg-primary-10 text-on-primary-navy pt-14 pb-8">
      <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-on-primary-navy/15">
          <!-- Brand & Contact Info -->
          <div class="lg:col-span-4 flex flex-col gap-4">
            <div class="flex items-center gap-3">
              <div class="flex h-10 w-10 items-center justify-center rounded-md bg-royal-blue text-on-royal-blue">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M12 3L4 7V12C4 16.97 7.41 21.56 12 22.75C16.59 21.56 20 16.97 20 12V7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
                  <path d="M8.5 11.5L12 9.5L15.5 11.5V15.5C14.4 14.9 13.2 14.7 12 15.2C10.8 14.7 9.6 14.9 8.5 15.5V11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"></path>
                </svg>
              </div>
              <div>
                <p class="font-headline text-title-md text-on-primary-navy">{{ $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah' }}</p>
                <p class="font-label text-label-sm text-primary-80">{{ $siteSettings['school_tagline'] ?? 'Berilmu, Berakhlak, Berprestasi' }}</p>
              </div>
            </div>

            <div class="flex flex-col gap-2.5 font-body text-body-md text-primary-90">
              <p class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">location_on</span>
                <span>{{ $siteSettings['address_full'] ?? 'Jl. Pendidikan Islam No. 45, Sleman, DI Yogyakarta 55281' }}</span>
              </p>
              <p class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">call</span>
                <span class="tabular-nums">{{ $siteSettings['phone'] ?? '(0274) 558-2190' }}</span>
              </p>
              <p class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">mail</span>
                <span>{{ $siteSettings['email'] ?? 'info@madrasahalhikmah.sch.id' }}</span>
              </p>
            </div>

            <div class="flex items-center gap-3 pt-1">
              <a href="{{ $siteSettings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Madrasah" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-on-primary-navy/10 text-on-primary-navy hover:bg-royal-blue transition-colors">
                <span class="material-symbols-outlined text-title-md">photo_camera</span>
              </a>
              <a href="{{ $siteSettings['youtube_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube Madrasah" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-on-primary-navy/10 text-on-primary-navy hover:bg-royal-blue transition-colors">
                <span class="material-symbols-outlined text-title-md">smart_display</span>
              </a>
              <a href="{{ $siteSettings['facebook_url'] ?? route('home') }}" target="_blank" rel="noopener noreferrer" aria-label="Portal Sosial Madrasah" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-on-primary-navy/10 text-on-primary-navy hover:bg-royal-blue transition-colors">
                <span class="material-symbols-outlined text-title-md">public</span>
              </a>
            </div>
          </div>

          <!-- Navigasi Cepat -->
          <div class="lg:col-span-3 flex flex-col gap-3">
            <h3 class="font-title text-title-md text-on-primary-navy">Navigasi Cepat</h3>
            <ul class="flex flex-col gap-2 font-body text-body-md text-primary-90">
              <li><a href="{{ route('home') }}" class="hover:text-on-primary-navy transition-colors">Beranda</a></li>
              <li><a href="{{ route('profile') }}" class="hover:text-on-primary-navy transition-colors">Profil Madrasah</a></li>
              <li><a href="{{ route('vision-mission') }}" class="hover:text-on-primary-navy transition-colors">Visi, Misi & Nilai Inti</a></li>
              <li><a href="{{ route('posts.index') }}" class="hover:text-on-primary-navy transition-colors">Berita & Artikel</a></li>
              <li><a href="{{ route('announcements') }}" class="hover:text-on-primary-navy transition-colors">Pengumuman & Agenda</a></li>
              <li><a href="{{ route('documents.index') }}" class="hover:text-on-primary-navy transition-colors">Dokumen & Unduhan</a></li>
              <li><a href="{{ route('gallery.photos') }}" class="hover:text-on-primary-navy transition-colors">Galeri Foto & Video</a></li>
            </ul>
          </div>

          <!-- Tautan Akademik & Halaman -->
          <div class="lg:col-span-3 flex flex-col gap-3">
            <h3 class="font-title text-title-md text-on-primary-navy">Program & Layanan</h3>
            <ul class="flex flex-col gap-2 font-body text-body-md text-primary-90">
              @foreach(($navPrograms ?? collect())->take(4) as $prog)
                <li><a href="{{ route('academic') }}#{{ $prog->slug }}" class="hover:text-on-primary-navy transition-colors">{{ $prog->title }}</a></li>
              @endforeach
              @foreach($customFooterPages ?? [] as $cPage)
                <li><a href="{{ route('pages.show', $cPage->slug) }}" class="hover:text-on-primary-navy transition-colors">{{ $cPage->title }}</a></li>
              @endforeach
            </ul>
          </div>

          <!-- Informasi PPDB -->
          <div class="lg:col-span-2 flex flex-col gap-3">
            <h3 class="font-title text-title-md text-on-primary-navy">Informasi PPDB</h3>
            <p class="font-body text-body-md text-primary-90">{{ $siteSettings['ppdb_hours'] ?? 'Pendaftaran Tahun Ajaran 2026/2027 dibuka setiap hari kerja pukul 07.30–14.30 WIB.' }}</p>
            <a href="{{ route('ppdb.register') }}" class="inline-flex w-fit items-center gap-1.5 font-label text-label-lg text-gold-accent hover:text-gold-soft transition-colors">
              <span>Daftar PPDB</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="{{ route('ppdb.check-status') }}" class="inline-flex w-fit items-center gap-1.5 font-label text-label-sm text-primary-80 hover:text-on-primary-navy transition-colors">
              <span>Cek Status Pendaftaran</span>
            </a>
          </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-body text-body-md text-primary-80">
          <p>© {{ date('Y') }} {{ $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah' }}. Hak Cipta Dilindungi.</p>
          <div class="flex items-center gap-4">
            <span>{{ $siteSettings['school_tagline'] ?? 'Berilmu, Berakhlak, Berprestasi' }}</span>
            <span class="text-primary-90/40">|</span>
            <a href="{{ route('admin.login') }}" class="hover:text-on-primary-navy">Portal Admin</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
  @stack('scripts')
</body>
</html>
