@extends('layouts.admin')

@section('title', 'Kelola Galeri & Media')
@section('page_title', 'Kelola Galeri & Media')

@section('header_actions')
  <div class="flex items-center gap-2">
    <a href="{{ route('admin.galleries.index', ['type' => 'all']) }}" class="rounded-full px-3.5 py-1.5 font-label text-label-sm {{ $type === 'all' ? 'bg-primary-navy text-on-primary-navy' : 'bg-light-blue text-primary-navy' }}">Semua</a>
    <a href="{{ route('admin.galleries.index', ['type' => 'photo']) }}" class="rounded-full px-3.5 py-1.5 font-label text-label-sm {{ $type === 'photo' ? 'bg-primary-navy text-on-primary-navy' : 'bg-light-blue text-primary-navy' }}">Foto</a>
    <a href="{{ route('admin.galleries.index', ['type' => 'video']) }}" class="rounded-full px-3.5 py-1.5 font-label text-label-sm {{ $type === 'video' ? 'bg-primary-navy text-on-primary-navy' : 'bg-light-blue text-primary-navy' }}">Video</a>
  </div>
@endsection

@section('content')
<div x-data="{ mediaType: 'photo' }" class="flex flex-col gap-6">
  <!-- Upload / Add Form -->
  <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
    @csrf
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="font-title text-title-md text-primary-navy">Unggah Foto atau Tambah Video Galeri</h2>
      <div class="flex gap-2">
        <label class="inline-flex items-center gap-1.5 cursor-pointer rounded-full px-4 py-1.5 font-label text-label-sm border border-light-outline-variant" :class="mediaType === 'photo' ? 'bg-royal-blue text-on-royal-blue border-royal-blue' : 'bg-light-surface text-primary-navy'">
          <input type="radio" name="media_type" value="photo" x-model="mediaType" class="sr-only">
          <span>Foto Dokumentasi</span>
        </label>
        <label class="inline-flex items-center gap-1.5 cursor-pointer rounded-full px-4 py-1.5 font-label text-label-sm border border-light-outline-variant" :class="mediaType === 'video' ? 'bg-royal-blue text-on-royal-blue border-royal-blue' : 'bg-light-surface text-primary-navy'">
          <input type="radio" name="media_type" value="video" x-model="mediaType" class="sr-only">
          <span>Video Liputan</span>
        </label>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Judul Item</span>
        <input type="text" name="title" required placeholder="Misal: Halaqah Tahfidz Pagi" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Kategori</span>
        <select name="category_id" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Keterangan Singkat</span>
        <input type="text" name="caption" placeholder="Kegiatan Keagamaan" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy" x-text="mediaType === 'photo' ? 'File Foto (Wajib)' : 'Thumbnail Video (Opsional)'">File Foto</span>
        <input type="file" name="image" accept="image/*" class="rounded-md border border-light-outline-variant px-3.5 py-1.5 font-body text-body-md">
      </label>
      <label x-show="mediaType === 'video'" x-cloak class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">URL Video YouTube / MP4</span>
        <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label x-show="mediaType === 'video'" x-cloak class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Durasi Video</span>
        <input type="text" name="duration_label" placeholder="04:32 Menit" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <div class="flex items-center gap-4">
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="show_on_home" value="1" checked class="rounded border-light-outline-variant text-royal-blue">
          <span class="font-label text-label-sm text-primary-navy">Tampil di Beranda</span>
        </label>
        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-5 py-2 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">
          <span class="material-symbols-outlined text-title-md">upload</span>
          <span>Simpan Galeri</span>
        </button>
      </div>
    </div>
  </form>

  <!-- Gallery Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($galleries as $item)
      <div class="rounded-xl overflow-hidden bg-light-surface border border-light-outline-variant/60 shadow-sm">
        <div class="relative">
          <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
          <span class="absolute top-3 left-3 rounded-full bg-primary-navy/85 px-3 py-0.5 font-label text-label-sm text-on-primary-navy">
            {{ $item->media_type === 'video' ? 'Video' : 'Foto' }}
          </span>
        </div>
        <div class="p-4 flex items-center justify-between gap-3">
          <div>
            <p class="font-title text-title-md text-primary-navy">{{ $item->title }}</p>
            <p class="font-label text-label-sm text-light-on-surface-variant">{{ $item->category?->name }}</p>
          </div>
          <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item galeri ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="font-label text-label-sm text-error hover:underline">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>

  <div>{{ $galleries->links() }}</div>
</div>
@endsection
