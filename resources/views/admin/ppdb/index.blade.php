@extends('layouts.admin')

@section('title', 'Kelola Pendaftar PPDB')
@section('page_title', 'Kelola Pendaftar PPDB')

@section('header_actions')
  <div class="flex items-center gap-2">
    <span class="rounded-full bg-light-blue px-3.5 py-1.5 font-label text-label-sm text-primary-navy tabular-nums">{{ $totalRegistrations }} Total Pendaftar</span>
    <a href="{{ route('admin.ppdb.export', request()->only(['track', 'status'])) }}" class="inline-flex items-center gap-1.5 rounded-full bg-teal-deep px-4 py-1.5 font-label text-label-sm text-on-teal-deep hover:bg-primary-navy transition-colors">
      <span class="material-symbols-outlined text-body-lg">download</span>
      <span>Export Excel (CSV)</span>
    </a>
  </div>
@endsection

@section('content')
<div class="flex flex-col gap-6">
  <!-- Filter Bar -->
  <form method="GET" action="{{ route('admin.ppdb.index') }}" class="rounded-xl bg-light-surface p-4 border border-light-outline-variant/60 shadow-sm flex flex-wrap items-center gap-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari no. registrasi, nama, NISN, asal sekolah..." class="flex-1 min-w-[220px] rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
    <select name="track" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      <option value="">Semua Jalur</option>
      <option value="reguler" {{ request('track') === 'reguler' ? 'selected' : '' }}>Reguler</option>
      <option value="prestasi" {{ request('track') === 'prestasi' ? 'selected' : '' }}>Jalur Prestasi</option>
      <option value="tahfidz" {{ request('track') === 'tahfidz' ? 'selected' : '' }}>Jalur Tahfidz</option>
    </select>
    <select name="status" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      <option value="">Semua Status</option>
      <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
      <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Perbaikan Berkas</option>
      <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
      <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
      <option value="waitlist" {{ request('status') === 'waitlist' ? 'selected' : '' }}>Cadangan</option>
      <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Tidak Diterima</option>
    </select>
    <button type="submit" class="rounded-full bg-primary-navy px-5 py-2 font-label text-label-sm text-on-primary-navy">Filter</button>
  </form>

  <!-- Registrations Table -->
  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">No. Registrasi</th>
          <th class="px-5 py-3.5">Nama Calon Siswa</th>
          <th class="px-5 py-3.5">Jalur</th>
          <th class="px-5 py-3.5">Asal Sekolah</th>
          <th class="px-5 py-3.5">Status Berkas</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($registrations as $reg)
          <tr>
            <td class="px-5 py-3.5 tabular-nums font-medium text-primary-navy">{{ $reg->registration_number }}</td>
            <td class="px-5 py-3.5">
              <p class="font-medium text-primary-navy">{{ $reg->full_name }}</p>
              <p class="font-label text-label-sm text-light-on-surface-variant tabular-nums">NISN: {{ $reg->nisn }} • WA: {{ $reg->whatsapp_number }}</p>
            </td>
            <td class="px-5 py-3.5">{{ $reg->trackLabel() }}</td>
            <td class="px-5 py-3.5">{{ $reg->origin_school }}</td>
            <td class="px-5 py-3.5"><span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $reg->statusBadgeClasses() }}">{{ $reg->statusLabel() }}</span></td>
            <td class="px-5 py-3.5 text-right">
              <a href="{{ route('admin.ppdb.show', $reg) }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Detail & Verifikasi</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada pendaftar PPDB.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div>{{ $registrations->links() }}</div>

  <!-- PPDB Periods Management -->
  <div class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
    <h2 class="font-title text-title-md text-primary-navy">Pengaturan Gelombang / Periode PPDB</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @foreach($periods as $p)
        <div class="rounded-xl bg-light-surface-container-low p-4 border border-light-outline-variant/50 flex items-center justify-between gap-4">
          <div>
            <p class="font-title text-title-md text-primary-navy">{{ $p->wave_name }} ({{ $p->academic_year }})</p>
            <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $p->start_date->translatedFormat('d M Y') }} – {{ $p->end_date->translatedFormat('d M Y') }} • Kuota: {{ $p->quota ?? 'Tidak terbatas' }}</p>
          </div>
          <form action="{{ route('admin.ppdb.periods.toggle', $p) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="rounded-full px-3.5 py-1 font-label text-label-sm {{ $p->is_active ? 'bg-tertiary-95 text-teal-deep' : 'bg-gold-soft text-on-gold-soft' }}">
              {{ $p->is_active ? 'Dibuka' : 'Ditutup' }}
            </button>
          </form>
        </div>
      @endforeach
    </div>

    <form action="{{ route('admin.ppdb.periods.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-5 gap-3 pt-4 border-t border-light-outline-variant/40 items-end">
      @csrf
      <input type="text" name="academic_year" required placeholder="TA: 2026/2027" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
      <input type="text" name="wave_name" required placeholder="Gelombang II" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
      <input type="date" name="start_date" required class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
      <input type="date" name="end_date" required class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
      <button type="submit" class="rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">Buka Gelombang</button>
    </form>
  </div>
</div>
@endsection
