@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Program Akademik' : 'Tambah Program Akademik')
@section('page_title', $program->exists ? 'Edit Program Akademik' : 'Tambah Program Akademik')

@section('header_actions')
  <a href="{{ route('admin.programs.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="max-w-4xl">
  <form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" method="POST" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf
    @if($program->exists) @method('PUT') @endif

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Nama Program Akademik</span>
      <input type="text" name="title" value="{{ old('title', $program->title) }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Ikon (Material Symbols)</span>
        <input type="text" name="icon_name" value="{{ old('icon_name', $program->icon_name ?? 'menu_book') }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Tema Warna Ikon</span>
        <select name="icon_theme" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          <option value="teal" {{ old('icon_theme', $program->icon_theme) === 'teal' ? 'selected' : '' }}>Teal</option>
          <option value="blue" {{ old('icon_theme', $program->icon_theme) === 'blue' ? 'selected' : '' }}>Royal Blue</option>
          <option value="navy" {{ old('icon_theme', $program->icon_theme) === 'navy' ? 'selected' : '' }}>Navy</option>
          <option value="gold" {{ old('icon_theme', $program->icon_theme) === 'gold' ? 'selected' : '' }}>Gold</option>
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Urutan</span>
        <input type="number" name="sort_order" value="{{ old('sort_order', $program->sort_order ?? 1) }}" min="0" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Deskripsi Singkat (Tampil di Beranda)</span>
      <textarea name="short_description" rows="3" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('short_description', $program->short_description) }}</textarea>
    </label>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Deskripsi Lengkap (Halaman Akademik)</span>
      <textarea name="full_description" rows="4" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('full_description', $program->full_description) }}</textarea>
    </label>

    <div class="flex flex-wrap gap-6">
      <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="show_on_home" value="1" {{ old('show_on_home', $program->show_on_home) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
        <span class="font-label text-label-lg text-primary-navy">Tampilkan di Beranda</span>
      </label>
      <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $program->is_active) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
        <span class="font-label text-label-lg text-primary-navy">Program Aktif</span>
      </label>
    </div>

    <div class="pt-2">
      <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy">Simpan Program</button>
    </div>
  </form>
</div>
@endsection
