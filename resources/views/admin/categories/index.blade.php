@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kategori Konten Website')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
  <div class="lg:col-span-4">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
      @csrf
      <h2 class="font-title text-title-md text-primary-navy">Tambah Kategori Baru</h2>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Modul</span>
        <select name="module_type" required class="rounded-md border border-light-outline-variant px-3.5 py-2.5 font-body text-body-md">
          <option value="post">Berita & Artikel</option>
          <option value="announcement">Pengumuman</option>
          <option value="agenda">Agenda Kegiatan</option>
          <option value="gallery">Galeri</option>
          <option value="document">Dokumen Resmi</option>
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Nama Kategori</span>
        <input type="text" name="name" required placeholder="Contoh: Prestasi Nasional" class="rounded-md border border-light-outline-variant px-3.5 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Warna Badge</span>
        <select name="badge_style" required class="rounded-md border border-light-outline-variant px-3.5 py-2.5 font-body text-body-md">
          <option value="blue">Biru (Akademik / Umum)</option>
          <option value="teal">Teal (Keagamaan / Islami)</option>
          <option value="gold">Emas (Prestasi / PPDB)</option>
          <option value="navy">Navy (Institusional)</option>
        </select>
      </label>
      <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Simpan Kategori</button>
    </form>
  </div>

  <div class="lg:col-span-8 rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Nama</th>
          <th class="px-5 py-3.5">Modul</th>
          <th class="px-5 py-3.5">Tampilan Badge</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @foreach($categories as $cat)
          <tr>
            <td class="px-5 py-3 font-medium text-primary-navy">{{ $cat->name }}</td>
            <td class="px-5 py-3">{{ $cat->moduleLabel() }}</td>
            <td class="px-5 py-3"><span class="rounded-full px-3 py-0.5 font-label text-label-sm {{ $cat->badgeClasses() }}">{{ $cat->name }}</span></td>
            <td class="px-5 py-3 text-right">
              <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="font-label text-label-sm text-error hover:underline">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
