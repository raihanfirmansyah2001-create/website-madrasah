@extends('layouts.admin')

@section('title', $announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('page_title', $announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman Baru')

@section('header_actions')
  <a href="{{ route('admin.announcements.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="max-w-4xl">
  <form action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf
    @if($announcement->exists) @method('PUT') @endif

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Judul Pengumuman</span>
      <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required placeholder="Contoh: Pembukaan Pendaftaran PPDB Gelombang I" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Kategori</span>
        <select name="category_id" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $announcement->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Tanggal Publikasi</span>
        <input type="date" name="published_date" value="{{ old('published_date', ($announcement->published_date ?? now())->format('Y-m-d')) }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Status</span>
        <select name="status" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          <option value="active" {{ old('status', $announcement->status) === 'active' ? 'selected' : '' }}>Aktif</option>
          <option value="archived" {{ old('status', $announcement->status) === 'archived' ? 'selected' : '' }}>Arsip</option>
        </select>
      </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Berlaku Hingga (Opsional)</span>
        <input type="date" name="valid_until" value="{{ old('valid_until', $announcement->valid_until?->format('Y-m-d')) }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Lampiran Edaran (PDF/JPG Opsional)</span>
        <input type="file" name="attachment" accept=".pdf,image/*" class="rounded-md border border-light-outline-variant px-4 py-2 font-body text-body-md">
      </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Label Tombol Aksi (Opsional)</span>
        <input type="text" name="cta_label" value="{{ old('cta_label', $announcement->cta_label) }}" placeholder="Misal: Daftar PPDB" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">URL Tujuan Tombol (Opsional)</span>
        <input type="text" name="cta_url" value="{{ old('cta_url', $announcement->cta_url) }}" placeholder="Misal: /ppdb" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Ringkasan Pengumuman</span>
      <textarea name="summary" rows="4" required placeholder="Tuliskan detail pengumuman resmi madrasah..." class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('summary', $announcement->summary) }}</textarea>
    </label>

    <label class="inline-flex items-center gap-2 cursor-pointer">
      <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
      <span class="font-label text-label-lg text-primary-navy">Sematkan di bagian teratas (Pinned)</span>
    </label>

    <div class="pt-2">
      <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy">Simpan & Publikasikan</button>
    </div>
  </form>
</div>
@endsection
