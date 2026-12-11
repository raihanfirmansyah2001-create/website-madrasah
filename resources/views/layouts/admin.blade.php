<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin CMS') — {{ $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    @php
      $user = auth()->user();
      $canContent = $user && $user->hasRole(['super_admin', 'admin_humas']);
      $canPpdb = $user && $user->hasRole(['super_admin', 'panitia_ppdb']);
      $isSuper = $user && $user->isSuperAdmin();
    @endphp

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-primary-10/60 backdrop-blur-sm lg:hidden"></div>

    <!-- Navy Sidebar (Responsive Drawer on Mobile, Fixed on Desktop) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 lg:static flex w-64 shrink-0 min-h-screen flex-col bg-primary-navy text-on-primary-navy p-5 justify-between transition-transform duration-surface-enter">
      <div class="flex flex-col gap-5">
        <div class="flex items-center justify-between pb-4 border-b border-on-primary-navy/15">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-md bg-royal-blue text-on-royal-blue">
              <span class="material-symbols-outlined">school</span>
            </div>
            <div>
              <p class="font-headline text-label-lg text-on-primary-navy">CMS Madrasah</p>
              <p class="font-label text-label-sm text-primary-80">{{ $user?->roleLabel() }}</p>
            </div>
          </div>
          <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu admin" class="lg:hidden text-primary-80 hover:text-on-primary-navy">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>

        <nav aria-label="Menu Admin" class="flex flex-col gap-1 font-label text-label-lg">
          <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-md px-3 py-2.5 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">dashboard</span><span>Dashboard</span>
          </a>

          @if($isSuper)
          <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">account_balance</span><span>Profil Madrasah</span>
          </a>
          <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.pages.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">web</span><span>Halaman Website</span>
          </a>
          @endif

          @if($canContent)
          <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.posts.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">newspaper</span><span>Berita & Artikel</span>
          </a>
          <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">label</span><span>Kategori</span>
          </a>
          <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.announcements.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">campaign</span><span>Pengumuman</span>
          </a>
          <a href="{{ route('admin.agendas.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.agendas.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">event</span><span>Agenda</span>
          </a>
          <a href="{{ route('admin.teachers.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.teachers.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">groups</span><span>Guru & Tendik</span>
          </a>
          <a href="{{ route('admin.programs.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.programs.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">menu_book</span><span>Program Akademik</span>
          </a>
          <a href="{{ route('admin.galleries.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.galleries.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">photo_library</span><span>Galeri</span>
          </a>
          <a href="{{ route('admin.documents.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.documents.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">description</span><span>Dokumen</span>
          </a>
          @endif

          @if($canPpdb)
          <a href="{{ route('admin.ppdb.index') }}" class="flex items-center justify-between gap-2 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.ppdb.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="flex items-center gap-3"><span class="material-symbols-outlined text-title-md">assignment_ind</span><span>PPDB</span></span>
            @if(($pendingPpdbCount ?? 0) > 0)
              <span class="rounded-full bg-gold-accent px-2 py-0.5 text-[11px] font-bold text-on-gold-accent tabular-nums">{{ $pendingPpdbCount }}</span>
            @endif
          </a>
          @endif

          @if($canContent)
          <a href="{{ route('admin.media.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.media.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">perm_media</span><span>Media Library</span>
          </a>
          <a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between gap-2 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.messages.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="flex items-center gap-3"><span class="material-symbols-outlined text-title-md">mail</span><span>Pesan Kontak</span></span>
            @if(($unreadContactCount ?? 0) > 0)
              <span class="rounded-full bg-teal px-2 py-0.5 text-[11px] font-bold text-on-teal tabular-nums">{{ $unreadContactCount }}</span>
            @endif
          </a>
          @endif

          @if($isSuper)
          <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">settings</span><span>Pengaturan</span>
          </a>
          <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-md px-3 py-2 transition-colors {{ request()->routeIs('admin.users.*', 'admin.logs.*') ? 'bg-royal-blue text-on-royal-blue' : 'text-primary-90 hover:bg-primary-20' }}">
            <span class="material-symbols-outlined text-title-md">admin_panel_settings</span><span>Manajemen Admin</span>
          </a>
          @endif
        </nav>
      </div>

      <form action="{{ route('admin.logout') }}" method="POST" class="pt-4 border-t border-on-primary-navy/15">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 rounded-md px-3 py-2 text-primary-80 hover:bg-primary-20 hover:text-on-primary-navy font-label text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md">logout</span><span>Keluar</span>
        </button>
      </form>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Bar -->
      <header class="h-16 bg-light-surface border-b border-light-outline-variant/60 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-30">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" @click="sidebarOpen = true" aria-label="Buka sidebar admin" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-md border border-light-outline-variant text-primary-navy hover:bg-light-blue">
            <span class="material-symbols-outlined">menu</span>
          </button>
          <h1 class="font-headline text-title-md text-primary-navy truncate">@yield('page_title', 'Dashboard Utama')</h1>
        </div>
        <div class="flex items-center gap-4 shrink-0">
          @yield('header_actions')
          <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1 font-label text-label-sm text-royal-blue hover:text-primary-navy">
            <span>Lihat Website</span>
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
          </a>
          <div class="flex items-center gap-2.5">
            <img src="{{ $user?->avatar_url ?? asset('images/seed/principal-ahmad-fauzi.jpg') }}" alt="{{ $user?->name }}" class="h-9 w-9 rounded-full object-cover border border-light-outline-variant">
            <span class="hidden sm:inline font-label text-label-lg text-primary-navy">{{ $user?->name }}</span>
          </div>
        </div>
      </header>

      <main class="p-4 sm:p-6 lg:p-8 flex flex-col gap-6">
        @if(session('success'))
          <div class="rounded-xl border border-teal/40 bg-tertiary-95/70 px-4 py-3 text-teal-deep flex items-center justify-between gap-3" role="status">
            <div class="flex items-center gap-2.5">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
              <span class="font-label text-label-lg">{{ session('success') }}</span>
            </div>
          </div>
        @endif

        @if($errors->any())
          <div class="rounded-xl border border-error/30 bg-error/10 px-4 py-3 text-error" role="alert">
            <p class="font-label text-label-lg mb-1">Periksa kembali input berikut:</p>
            <ul class="list-disc pl-5 font-body text-body-md">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>
  @stack('scripts')
</body>
</html>
