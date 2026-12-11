@extends('layouts.admin')

@section('title', 'Kelola Program Akademik')
@section('page_title', 'Program Akademik Madrasah')

@section('header_actions')
  <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">
    <span class="material-symbols-outlined text-body-lg">add</span><span>Tambah Program</span>
  </a>
@endsection

@section('content')
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($programs as $program)
      <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col justify-between gap-4">
        <div class="flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-light-blue text-royal-blue"><span class="material-symbols-outlined">{{ $program->icon_name }}</span></span>
            <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $program->is_active ? 'bg-tertiary-95 text-teal-deep' : 'bg-gold-soft text-on-gold-soft' }}">{{ $program->is_active ? 'Aktif' : 'Nonaktif' }}</span>
          </div>
          <h2 class="font-title text-title-md text-primary-navy">{{ $program->title }}</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->short_description }}</p>
        </div>
        <div class="pt-4 border-t border-light-outline-variant/40 flex items-center justify-between">
          <a href="{{ route('admin.programs.edit', $program) }}" class="font-label text-label-sm text-royal-blue">Edit Program</a>
          <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Hapus program ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endsection
