@extends('layouts.admin')

@section('title', 'Media Library')
@section('page_title', 'Media Library Terpusat')

@section('content')
<div class="flex flex-col gap-6">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
    <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-8 rounded-2xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm flex flex-wrap items-end gap-3">
      @csrf
      <label class="flex-1 min-w-[200px] flex flex-col gap-1">
        <span class="font-label text-label-sm text-primary-navy">Unggah File Baru (JPG, PNG, WebP, PDF)</span>
        <input type="file" name="file" required class="rounded-md border border-light-outline-variant px-3 py-1.5 font-body text-body-md">
      </label>
      <label class="flex-1 min-w-[160px] flex flex-col gap-1">
        <span class="font-label text-label-sm text-primary-navy">Judul / Alt Text</span>
        <input type="text" name="title" placeholder="Dokumentasi kegiatan" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
      </label>
      <button type="submit" class="rounded-full bg-royal-blue px-5 py-2.5 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy">Unggah</button>
    </form>

    <form method="GET" action="{{ route('admin.media.index') }}" class="lg:col-span-4 rounded-2xl bg-light-surface p-5 border border-light-outline-variant/60 shadow-sm flex items-end gap-2">
      <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama file..." class="flex-1 rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
      <button type="submit" class="rounded-full bg-primary-navy px-4 py-2 font-label text-label-sm text-on-primary-navy">Cari</button>
    </form>
  </div>

  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
    @foreach($mediaFiles as $media)
      <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 overflow-hidden shadow-sm flex flex-col justify-between">
        @if($media->isImage())
          <img src="{{ $media->url }}" alt="{{ $media->alt_text }}" class="w-full h-32 object-cover">
        @else
          <div class="h-32 bg-light-blue flex items-center justify-center text-royal-blue">
            <span class="material-symbols-outlined text-display-lg">description</span>
          </div>
        @endif
        <div class="p-3 flex flex-col gap-2">
          <p class="font-label text-label-sm text-primary-navy truncate" title="{{ $media->file_name }}">{{ $media->title ?: $media->file_name }}</p>
          <p class="font-body text-[12px] text-light-on-surface-variant tabular-nums">{{ $media->file_size_kb }} KB</p>
          <div class="flex items-center justify-between pt-1 border-t border-light-outline-variant/40">
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $media->url }}')" class="font-label text-[12px] text-royal-blue hover:underline">Salin URL</button>
            @if(!str_starts_with($media->file_path, 'images/seed/'))
              <form action="{{ route('admin.media.destroy', $media) }}" method="POST" onsubmit="return confirm('Hapus media ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="font-label text-[12px] text-error hover:underline">Hapus</button>
              </form>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div>{{ $mediaFiles->links() }}</div>
</div>
@endsection
