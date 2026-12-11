@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page_title', 'Pengumuman Madrasah')

@section('header_actions')
  <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">
    <span class="material-symbols-outlined text-body-lg">add</span><span>Buat Pengumuman</span>
  </a>
@endsection

@section('content')
  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Judul Pengumuman</th>
          <th class="px-5 py-3.5">Kategori</th>
          <th class="px-5 py-3.5">Tanggal</th>
          <th class="px-5 py-3.5">Status</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($announcements as $ann)
          <tr>
            <td class="px-5 py-3.5">
              <p class="font-medium text-primary-navy">{{ $ann->title }} @if($ann->is_pinned) <span class="text-gold-accent font-label text-label-sm">[Pinned]</span> @endif</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ Str::limit($ann->summary, 80) }}</p>
            </td>
            <td class="px-5 py-3.5"><span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $ann->category?->badgeClasses() }}">{{ $ann->category?->name }}</span></td>
            <td class="px-5 py-3.5 tabular-nums">{{ $ann->published_date?->translatedFormat('d M Y') }}</td>
            <td class="px-5 py-3.5">
              <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $ann->status === 'active' ? 'bg-tertiary-95 text-teal-deep' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                {{ $ann->status === 'active' ? 'Aktif' : 'Arsip' }}
              </span>
            </td>
            <td class="px-5 py-3.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-3">
                <a href="{{ route('admin.announcements.edit', $ann) }}" class="font-label text-label-sm text-royal-blue">Edit</a>
                <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada pengumuman.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div>{{ $announcements->links() }}</div>
@endsection
