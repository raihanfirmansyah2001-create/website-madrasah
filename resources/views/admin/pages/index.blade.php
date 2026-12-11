@extends('layouts.admin')

@section('title', 'Kelola Halaman Website')
@section('page_title', 'Halaman Website (Statis & Dinamis)')

@section('header_actions')
  <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">
    <span class="material-symbols-outlined text-body-lg">add</span><span>Tambah Halaman</span>
  </a>
@endsection

@section('content')
<div class="flex flex-col gap-6">
  <!-- Custom Dynamic Pages -->
  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-light-outline-variant/50 flex items-center justify-between">
      <h2 class="font-title text-title-md text-primary-navy">Halaman Dinamis Tambahan (/halaman/slug)</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
          <tr>
            <th class="px-5 py-3">Judul Halaman</th>
            <th class="px-5 py-3">URL Slug</th>
            <th class="px-5 py-3">Footer</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
          @forelse($pages as $pg)
            <tr>
              <td class="px-5 py-3 font-medium text-primary-navy">{{ $pg->title }}</td>
              <td class="px-5 py-3 text-royal-blue">/halaman/{{ $pg->slug }}</td>
              <td class="px-5 py-3">{{ $pg->show_in_footer ? 'Tampil' : 'Tidak' }}</td>
              <td class="px-5 py-3"><span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $pg->is_published ? 'bg-tertiary-95 text-teal-deep' : 'bg-gold-soft text-on-gold-soft' }}">{{ $pg->is_published ? 'Aktif' : 'Draf' }}</span></td>
              <td class="px-5 py-3 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-3">
                  <a href="{{ route('pages.show', $pg->slug) }}" target="_blank" class="font-label text-label-sm text-light-on-surface-variant">Lihat</a>
                  <a href="{{ route('admin.pages.edit', $pg) }}" class="font-label text-label-sm text-royal-blue">Edit</a>
                  <form action="{{ route('admin.pages.destroy', $pg) }}" method="POST" onsubmit="return confirm('Hapus halaman ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-5 py-6 text-center text-light-on-surface-variant">Belum ada halaman dinamis.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Core System Pages Directory -->
  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-light-outline-variant/50">
      <h2 class="font-title text-title-md text-primary-navy">Direktori Halaman Utama Portal Madrasah</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 p-5">
      @foreach($corePages as [$label, $url, $desc])
        <a href="{{ $url }}" target="_blank" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/50 p-4 hover:border-royal-blue transition-colors flex flex-col gap-1">
          <div class="flex items-center justify-between">
            <span class="font-title text-title-md text-primary-navy">{{ $label }}</span>
            <span class="material-symbols-outlined text-royal-blue text-body-lg">open_in_new</span>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">{{ $desc }}</p>
        </a>
      @endforeach
    </div>
  </div>
</div>
@endsection
