@extends('layouts.admin')

@section('title', 'Dashboard Admin CMS')
@section('page_title', 'Dashboard Utama')

@section('content')
  <!-- Welcome Banner -->
  <div class="rounded-2xl bg-gradient-to-r from-primary-navy to-royal-blue p-6 text-on-primary-navy flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h2 class="font-headline text-headline-md text-on-primary-navy">Assalamu'alaikum, {{ auth()->user()->name }}</h2>
      <p class="font-body text-body-md text-primary-90 mt-1">Ringkasan aktivitas portal website, berita terbaru, dan pendaftar PPDB hari ini.</p>
    </div>
    @if(auth()->user()->hasRole(['super_admin', 'admin_humas']))
      <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 rounded-full bg-gold-accent px-5 py-2.5 font-label text-label-lg text-on-gold-accent shadow-sm hover:bg-gold-soft transition-colors">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
          <span>Tulis Berita</span>
        </a>
      </div>
    @endif
  </div>

  <!-- 4 Statistics Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm">
      <p class="font-label text-label-sm text-light-on-surface-variant">Total Pendaftar PPDB</p>
      <p class="font-headline text-headline-lg text-primary-navy mt-1 tabular-nums">{{ $totalPpdb }}</p>
      <p class="font-body text-body-md text-teal-deep mt-1">+{{ $weeklyPpdb }} pendaftar minggu ini</p>
    </div>
    <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm">
      <p class="font-label text-label-sm text-light-on-surface-variant">Berita Terbit</p>
      <p class="font-headline text-headline-lg text-royal-blue mt-1 tabular-nums">{{ $totalPublishedPosts }}</p>
      <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $monthlyPosts }} artikel baru bulan ini</p>
    </div>
    <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm">
      <p class="font-label text-label-sm text-light-on-surface-variant">Pengumuman Aktif</p>
      <p class="font-headline text-headline-lg text-primary-navy mt-1 tabular-nums">{{ $activeAnnouncements }}</p>
      <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $unreadMessages }} pesan kontak belum dibaca</p>
    </div>
    <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm">
      <p class="font-label text-label-sm text-light-on-surface-variant">Data Guru & Tendik</p>
      <p class="font-headline text-headline-lg text-teal-deep mt-1 tabular-nums">{{ $totalTeachers }}</p>
      <p class="font-body text-body-md text-light-on-surface-variant mt-1">Semua profil aktif terdata</p>
    </div>
  </div>

  <!-- Table + Quick Actions -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-hidden">
      <div class="p-5 border-b border-light-outline-variant/50 flex items-center justify-between">
        <h3 class="font-title text-title-md text-primary-navy">Berita Terbaru</h3>
        @if(auth()->user()->hasRole(['super_admin', 'admin_humas']))
          <a href="{{ route('admin.posts.create') }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Tambah Berita</a>
        @endif
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
            <tr>
              <th class="px-5 py-3">Judul Artikel</th>
              <th class="px-5 py-3">Kategori</th>
              <th class="px-5 py-3">Tanggal</th>
              <th class="px-5 py-3">Status</th>
              @if(auth()->user()->hasRole(['super_admin', 'admin_humas']))
                <th class="px-5 py-3 text-right">Aksi</th>
              @endif
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
            @forelse($latestPosts as $post)
              <tr>
                <td class="px-5 py-3.5 text-primary-navy font-medium">{{ Str::limit($post->title, 52) }}</td>
                <td class="px-5 py-3.5">{{ $post->category?->name }}</td>
                <td class="px-5 py-3.5 tabular-nums">{{ $post->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                <td class="px-5 py-3.5">
                  @if($post->status === 'published')
                    <span class="rounded-full bg-tertiary-95 px-2.5 py-0.5 font-label text-label-sm text-teal-deep">Terbit</span>
                  @else
                    <span class="rounded-full bg-gold-soft px-2.5 py-0.5 font-label text-label-sm text-on-gold-soft">Draf</span>
                  @endif
                </td>
                @if(auth()->user()->hasRole(['super_admin', 'admin_humas']))
                  <td class="px-5 py-3.5 text-right">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Edit</a>
                  </td>
                @endif
              </tr>
            @empty
              <tr><td colspan="5" class="px-5 py-6 text-center text-light-on-surface-variant">Belum ada artikel berita.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="lg:col-span-4 rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm p-5 flex flex-col gap-4">
      <h3 class="font-title text-title-md text-primary-navy">Aksi Cepat</h3>
      <div class="flex flex-col gap-2.5">
        @if(auth()->user()->hasRole(['super_admin', 'admin_humas']))
          <a href="{{ route('admin.announcements.create') }}" class="flex items-center justify-between rounded-lg bg-light-surface-container-low px-4 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors"><span>Buat Pengumuman Baru</span><span class="material-symbols-outlined text-royal-blue">arrow_forward</span></a>
          <a href="{{ route('admin.galleries.index') }}" class="flex items-center justify-between rounded-lg bg-light-surface-container-low px-4 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors"><span>Unggah Foto Galeri</span><span class="material-symbols-outlined text-royal-blue">arrow_forward</span></a>
        @endif
        @if(auth()->user()->hasRole(['super_admin', 'panitia_ppdb']))
          <a href="{{ route('admin.ppdb.index') }}" class="flex items-center justify-between rounded-lg bg-light-surface-container-low px-4 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors"><span>Verifikasi Pendaftar PPDB</span><span class="material-symbols-outlined text-royal-blue">arrow_forward</span></a>
        @endif
        @if(auth()->user()->isSuperAdmin())
          <a href="{{ route('admin.settings.index') }}" class="flex items-center justify-between rounded-lg bg-light-surface-container-low px-4 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors"><span>Pengaturan Website</span><span class="material-symbols-outlined text-royal-blue">arrow_forward</span></a>
        @endif
      </div>
    </div>
  </div>

  @if(auth()->user()->hasRole(['super_admin', 'panitia_ppdb']))
    <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-hidden">
      <div class="p-5 border-b border-light-outline-variant/50 flex items-center justify-between">
        <h3 class="font-title text-title-md text-primary-navy">Pendaftar PPDB Terbaru</h3>
        <a href="{{ route('admin.ppdb.index') }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Kelola Semua PPDB</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
            <tr>
              <th class="px-5 py-3">No. Registrasi</th>
              <th class="px-5 py-3">Nama Calon Siswa</th>
              <th class="px-5 py-3">Jalur</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
            @forelse($latestPpdb as $reg)
              <tr>
                <td class="px-5 py-3 tabular-nums font-medium text-primary-navy">{{ $reg->registration_number }}</td>
                <td class="px-5 py-3">{{ $reg->full_name }}</td>
                <td class="px-5 py-3">{{ $reg->trackLabel() }}</td>
                <td class="px-5 py-3"><span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $reg->statusBadgeClasses() }}">{{ $reg->statusLabel() }}</span></td>
                <td class="px-5 py-3 text-right"><a href="{{ route('admin.ppdb.show', $reg) }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Detail & Verifikasi</a></td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-5 py-6 text-center text-light-on-surface-variant">Belum ada pendaftar PPDB.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @endif
@endsection
