@extends('layouts.admin')

@section('title', 'Kelola Berita & Artikel')
@section('page_title', 'Berita & Artikel Madrasah')

@section('header_actions')
  <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-4 py-2 font-label text-label-sm text-on-royal-blue hover:bg-primary-navy transition-colors">
    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add</span>
    <span>Tulis Berita</span>
  </a>
@endsection

@section('content')
  <form method="GET" action="{{ route('admin.posts.index') }}" class="rounded-xl bg-light-surface p-4 border border-light-outline-variant/60 shadow-sm flex flex-wrap items-center gap-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..." class="flex-1 min-w-[200px] rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
    <select name="category_id" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
      @endforeach
    </select>
    <select name="status" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      <option value="">Semua Status</option>
      <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
      <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
    </select>
    <button type="submit" class="rounded-full bg-primary-navy px-5 py-2 font-label text-label-sm text-on-primary-navy hover:bg-royal-blue">Filter</button>
    @if(request()->hasAny(['q', 'category_id', 'status']))
      <a href="{{ route('admin.posts.index') }}" class="font-label text-label-sm text-light-on-surface-variant hover:text-primary-navy">Reset</a>
    @endif
  </form>

  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Artikel</th>
          <th class="px-5 py-3.5">Kategori</th>
          <th class="px-5 py-3.5">Tanggal</th>
          <th class="px-5 py-3.5">Status</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($posts as $post)
          <tr>
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="h-11 w-16 rounded object-cover shrink-0 border border-light-outline-variant/40">
                <div>
                  <p class="font-medium text-primary-navy">{{ $post->title }}</p>
                  <p class="font-label text-label-sm text-light-on-surface-variant">{{ $post->author_display_name }} • {{ $post->views_count }}x dibaca</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5"><span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $post->category?->badgeClasses() ?? 'bg-light-blue text-primary-navy' }}">{{ $post->category?->name }}</span></td>
            <td class="px-5 py-3.5 tabular-nums">{{ $post->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
            <td class="px-5 py-3.5">
              @if($post->status === 'published')
                <span class="rounded-full bg-tertiary-95 px-2.5 py-0.5 font-label text-label-sm text-teal-deep">Terbit</span>
              @else
                <span class="rounded-full bg-gold-soft px-2.5 py-0.5 font-label text-label-sm text-on-gold-soft">Draf</span>
              @endif
            </td>
            <td class="px-5 py-3.5 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-3">
                @if($post->status === 'published')
                  <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="font-label text-label-sm text-light-on-surface-variant hover:text-primary-navy">Lihat</a>
                @endif
                <a href="{{ route('admin.posts.edit', $post) }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Edit</a>
                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error hover:underline">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada berita ditemukan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div>{{ $posts->links() }}</div>
@endsection
