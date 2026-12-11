@extends('layouts.admin')

@section('title', 'Kelola Agenda Kegiatan')
@section('page_title', 'Agenda Kegiatan Madrasah')

@section('header_actions')
  <a href="{{ route('admin.agendas.create') }}" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">
    <span class="material-symbols-outlined text-body-lg">add</span><span>Tambah Agenda</span>
  </a>
@endsection

@section('content')
  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Tanggal</th>
          <th class="px-5 py-3.5">Nama Kegiatan</th>
          <th class="px-5 py-3.5">Waktu & Lokasi</th>
          <th class="px-5 py-3.5">Status</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($agendas as $agenda)
          <tr>
            <td class="px-5 py-3.5 tabular-nums font-medium text-primary-navy">{{ $agenda->event_date->translatedFormat('d M Y') }}</td>
            <td class="px-5 py-3.5">
              <p class="font-medium text-primary-navy">{{ $agenda->title }}</p>
              <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $agenda->category?->badgeClasses() }}">{{ $agenda->category?->name }}</span>
            </td>
            <td class="px-5 py-3.5">{{ $agenda->time_label }} • {{ $agenda->location }}</td>
            <td class="px-5 py-3.5">
              <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $agenda->is_published ? 'bg-tertiary-95 text-teal-deep' : 'bg-gold-soft text-on-gold-soft' }}">{{ $agenda->is_published ? 'Terbit' : 'Tersembunyi' }}</span>
            </td>
            <td class="px-5 py-3.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-3">
                <a href="{{ route('admin.agendas.edit', $agenda) }}" class="font-label text-label-sm text-royal-blue">Edit</a>
                <form action="{{ route('admin.agendas.destroy', $agenda) }}" method="POST" onsubmit="return confirm('Hapus agenda ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada agenda kegiatan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div>{{ $agendas->links() }}</div>
@endsection
