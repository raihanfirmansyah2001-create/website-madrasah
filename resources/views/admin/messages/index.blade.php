@extends('layouts.admin')

@section('title', 'Pesan Kontak Masuk')
@section('page_title', 'Inbox Pesan Kontak')

@section('content')
  <div class="flex flex-col gap-4">
    @forelse($messages as $msg)
      <div class="rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $msg->status === 'unread' ? 'bg-gold-soft text-on-gold-soft' : 'bg-tertiary-95 text-teal-deep' }}">{{ $msg->statusLabel() }}</span>
            <h2 class="font-title text-title-md text-primary-navy mt-2">{{ $msg->subject }}</h2>
            <p class="font-label text-label-sm text-light-on-surface-variant">Dari: {{ $msg->sender_name }} ({{ $msg->sender_contact }}) • {{ $msg->created_at->translatedFormat('d M Y H:i') }}</p>
          </div>
          <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
          </form>
        </div>

        <p class="font-body text-body-md text-light-on-surface bg-light-surface-container-low p-4 rounded-xl">{{ $msg->message }}</p>

        <form action="{{ route('admin.messages.update', $msg) }}" method="POST" class="flex flex-wrap items-center gap-3">
          @csrf @method('PATCH')
          <select name="status" class="rounded-md border border-light-outline-variant px-3 py-1.5 font-body text-body-md">
            <option value="unread" {{ $msg->status === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
            <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
            <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>Ditindaklanjuti</option>
          </select>
          <input type="text" name="admin_notes" value="{{ $msg->admin_notes }}" placeholder="Catatan tindak lanjut admin..." class="flex-1 min-w-[200px] rounded-md border border-light-outline-variant px-3 py-1.5 font-body text-body-md">
          <button type="submit" class="rounded-full bg-royal-blue px-4 py-1.5 font-label text-label-sm text-on-royal-blue">Simpan Status</button>
        </form>
      </div>
    @empty
      <x-empty-state icon="mail" title="Kotak Masuk Kosong" description="Belum ada pesan yang dikirim melalui halaman Kontak." />
    @endforelse
  </div>
  <div>{{ $messages->links() }}</div>
@endsection
