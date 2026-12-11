@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Berita' : 'Tambah Berita')
@section('page_title', $post->exists ? 'Edit Berita Madrasah' : 'Tambah Berita Madrasah')

@section('header_actions')
  <a href="{{ route('admin.posts.index') }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Kembali ke Daftar Berita</a>
@endsection

@section('content')
<div class="max-w-4xl" x-data="{ selectedMedia: '{{ old('existing_thumbnail', $post->thumbnail_path) }}', showMediaModal: false }">
  <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf
    @if($post->exists) @method('PUT') @endif

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Judul Berita / Artikel</span>
      <input type="text" name="title" value="{{ old('title', $post->title) }}" required placeholder="Contoh: Tim Olimpiade Madrasah Raih Medali Emas KSM" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Kategori</span>
        <select name="category_id" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Tanggal Publikasi</span>
        <input type="date" name="published_at" value="{{ old('published_at', ($post->published_at ?? now())->format('Y-m-d')) }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Nama Penulis</span>
        <input type="text" name="author_display_name" value="{{ old('author_display_name', $post->author_display_name ?? 'Tim Humas Madrasah') }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <div class="flex flex-col gap-2">
      <span class="font-label text-label-lg text-primary-navy">Gambar Utama (Thumbnail)</span>
      <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
        <input type="file" name="thumbnail" accept="image/*" class="flex-1 rounded-md border border-light-outline-variant px-4 py-2 font-body text-body-md">
        <button type="button" @click="showMediaModal = true" class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-4 py-2 font-label text-label-sm text-primary-navy hover:bg-light-blue">Pilih dari Media Library</button>
      </div>
      <input type="hidden" name="existing_thumbnail" :value="selectedMedia">
      <p x-show="selectedMedia" class="font-body text-body-md text-teal-deep">Aset terpilih: <span class="font-medium" x-text="selectedMedia"></span></p>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Ringkasan Singkat (Excerpt)</span>
      <textarea name="excerpt" rows="2" placeholder="Ringkasan singkat yang tampil di kartu beranda & daftar berita..." class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('excerpt', $post->excerpt) }}</textarea>
    </label>

    <div class="flex flex-col gap-1.5">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-lg text-primary-navy">Isi Berita Lengkap (HTML Aman Didukung)</span>
        <div class="flex gap-1.5 text-label-sm">
          <button type="button" onclick="wrapTag('post-content','&lt;p&gt;','&lt;/p&gt;')" class="rounded bg-light-blue px-2 py-0.5 text-primary-navy hover:bg-primary-90">Paragraf</button>
          <button type="button" onclick="wrapTag('post-content','&lt;strong&gt;','&lt;/strong&gt;')" class="rounded bg-light-blue px-2 py-0.5 text-primary-navy hover:bg-primary-90 font-bold">B</button>
          <button type="button" onclick="wrapTag('post-content','&lt;h2&gt;','&lt;/h2&gt;')" class="rounded bg-light-blue px-2 py-0.5 text-primary-navy hover:bg-primary-90">Subjudul</button>
        </div>
      </div>
      <textarea id="post-content" name="content" rows="9" required placeholder="Tuliskan isi berita atau artikel madrasah secara lengkap..." class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('content', $post->content) }}</textarea>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
      <button type="submit" name="submit_action" value="publish" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy transition-colors">Terbitkan Berita</button>
      <button type="submit" name="submit_action" value="draft" class="rounded-full border border-light-outline-variant bg-light-surface px-6 py-3 font-label text-label-lg text-primary-navy hover:bg-light-blue transition-colors">Simpan sebagai Draf</button>
    </div>
  </form>

  <!-- Media Library Picker Modal -->
  <div x-show="showMediaModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-primary-10/60 p-4" @keydown.escape.window="showMediaModal = false">
    <div class="w-full max-w-3xl rounded-2xl bg-light-surface p-6 shadow-2xl max-h-[80vh] flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-light-outline-variant/50 pb-3">
        <h3 class="font-headline text-title-md text-primary-navy">Pilih Gambar dari Media Library</h3>
        <button type="button" @click="showMediaModal = false" class="text-light-on-surface-variant hover:text-primary-navy"><span class="material-symbols-outlined">close</span></button>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 overflow-y-auto">
        @foreach($mediaFiles as $m)
          @if($m->isImage())
            <button type="button" @click="selectedMedia = '{{ $m->file_path }}'; showMediaModal = false" class="rounded-lg border border-light-outline-variant/60 overflow-hidden text-left hover:border-royal-blue focus:ring-2 focus:ring-royal-blue">
              <img src="{{ $m->url }}" alt="{{ $m->alt_text }}" class="w-full h-24 object-cover">
              <p class="p-2 font-label text-label-sm text-primary-navy truncate">{{ $m->title }}</p>
            </button>
          @endif
        @endforeach
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
function wrapTag(id, openTag, closeTag) {
  const el = document.getElementById(id);
  if (!el) return;
  const start = el.selectionStart;
  const end = el.selectionEnd;
  const sel = el.value.substring(start, end) || 'Teks di sini';
  el.value = el.value.substring(0, start) + openTag + sel + closeTag + el.value.substring(end);
  el.focus();
}
</script>
@endpush
@endsection
