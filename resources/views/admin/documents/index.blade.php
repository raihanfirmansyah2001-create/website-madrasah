@extends('layouts.admin')

@section('title', 'Kelola Dokumen Resmi')
@section('page_title', 'Dokumen & Unduhan Resmi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
  <div class="lg:col-span-4">
    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
      @csrf
      <h2 class="font-title text-title-md text-primary-navy">Unggah Dokumen Baru</h2>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Kategori Dokumen</span>
        <select name="category_id" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Judul Dokumen</span>
        <input type="text" name="title" required placeholder="Brosur PPDB 2026/2027" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Tanggal Publikasi</span>
        <input type="date" name="published_date" value="{{ now()->format('Y-m-d') }}" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Deskripsi Singkat</span>
        <textarea name="description" rows="3" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md"></textarea>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Berkas (PDF/DOCX/XLSX, maks 10MB)</span>
        <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_published" value="1" checked class="rounded border-light-outline-variant text-royal-blue">
        <span class="font-label text-label-sm text-primary-navy">Publikasikan di website</span>
      </label>
      <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Unggah Dokumen</button>
    </form>
  </div>

  <div class="lg:col-span-8 rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Dokumen</th>
          <th class="px-5 py-3.5">Kategori</th>
          <th class="px-5 py-3.5">Ukuran & Unduhan</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($documents as $doc)
          <tr>
            <td class="px-5 py-3.5">
              <p class="font-medium text-primary-navy">{{ $doc->title }}</p>
              <p class="font-label text-label-sm text-light-on-surface-variant uppercase">{{ $doc->file_ext }} • {{ $doc->published_date?->translatedFormat('d M Y') }}</p>
            </td>
            <td class="px-5 py-3.5">{{ $doc->category?->name }}</td>
            <td class="px-5 py-3.5 tabular-nums">{{ $doc->file_size_kb }} KB • {{ $doc->download_count }}x unduh</td>
            <td class="px-5 py-3.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-3">
                <a href="{{ route('documents.download', $doc) }}" class="font-label text-label-sm text-royal-blue">Unduh</a>
                <form action="{{ route('admin.documents.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada dokumen resmi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
