@extends('layouts.admin')

@section('title', $page->exists ? 'Edit Halaman Website' : 'Tambah Halaman Website')
@section('page_title', $page->exists ? 'Edit Halaman Website' : 'Tambah Halaman Website')

@section('header_actions')
  <a href="{{ route('admin.pages.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="max-w-4xl">
  <form action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Judul Halaman</span>
        <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Slug URL (Opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" placeholder="otomatis-dari-judul" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Subjudul / Pengantar</span>
      <input type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Konten Halaman (HTML Aman)</span>
      <textarea name="content" rows="9" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('content', $page->content) }}</textarea>
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Gambar Banner (Opsional)</span>
        <input type="file" name="banner" accept="image/*" class="rounded-md border border-light-outline-variant px-4 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Urutan Footer</span>
        <input type="number" name="sort_order" value="{{ old('sort_order', $page->sort_order ?? 10) }}" min="0" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <div class="flex flex-wrap gap-6">
      <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="show_in_footer" value="1" {{ old('show_in_footer', $page->show_in_footer) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
        <span class="font-label text-label-lg text-primary-navy">Tampilkan tautan di Footer</span>
      </label>
      <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $page->is_published) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
        <span class="font-label text-label-lg text-primary-navy">Terbitkan halaman</span>
      </label>
    </div>

    <div class="pt-2">
      <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy">Simpan Halaman</button>
    </div>
  </form>
</div>
@endsection
