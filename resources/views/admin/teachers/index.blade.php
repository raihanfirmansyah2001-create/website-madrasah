@extends('layouts.admin')

@section('title', 'Kelola Guru & Tendik')
@section('page_title', 'Kelola Guru & Tenaga Kependidikan')

@section('header_actions')
  <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-5 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
    <span>Tambah Guru</span>
  </a>
@endsection

@section('content')
  <form method="GET" action="{{ route('admin.teachers.index') }}" class="rounded-xl bg-light-surface p-4 border border-light-outline-variant/60 shadow-sm flex flex-wrap items-center gap-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau jabatan..." class="flex-1 min-w-[200px] rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
    <select name="category" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      <option value="">Semua Kategori</option>
      <option value="pimpinan" {{ request('category') === 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
      <option value="guru" {{ request('category') === 'guru' ? 'selected' : '' }}>Guru</option>
      <option value="tendik" {{ request('category') === 'tendik' ? 'selected' : '' }}>Tenaga Kependidikan</option>
    </select>
    <button type="submit" class="rounded-full bg-primary-navy px-5 py-2 font-label text-label-sm text-on-primary-navy">Filter</button>
  </form>

  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Nama Pendidik</th>
          <th class="px-5 py-3.5">Jabatan / Bidang</th>
          <th class="px-5 py-3.5">Status</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($teachers as $teacher)
          <tr>
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->full_name }}" class="h-10 w-10 rounded-full object-cover border border-light-blue">
                <div>
                  <p class="font-medium text-primary-navy">{{ $teacher->full_name }}</p>
                  <p class="font-label text-label-sm text-light-on-surface-variant">{{ $teacher->specialization }}</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5">{{ $teacher->position }}</td>
            <td class="px-5 py-3.5">
              <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $teacher->is_active ? 'bg-tertiary-95 text-teal-deep' : 'bg-gold-soft text-on-gold-soft' }}">{{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </td>
            <td class="px-5 py-3.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-3">
                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="font-label text-label-sm text-royal-blue">Edit</a>
                <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('Hapus data pendidik ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada data guru.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div>{{ $teachers->links() }}</div>
@endsection
