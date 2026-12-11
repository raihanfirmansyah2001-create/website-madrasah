@extends('layouts.admin')

@section('title', $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda')
@section('page_title', $agenda->exists ? 'Edit Agenda Kegiatan' : 'Tambah Agenda Kegiatan')

@section('header_actions')
  <a href="{{ route('admin.agendas.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="max-w-4xl">
  <form action="{{ $agenda->exists ? route('admin.agendas.update', $agenda) : route('admin.agendas.store') }}" method="POST" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf
    @if($agenda->exists) @method('PUT') @endif

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Nama Kegiatan / Agenda</span>
      <input type="text" name="title" value="{{ old('title', $agenda->title) }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Kategori</span>
        <select name="category_id" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $agenda->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Tanggal Mulai</span>
        <input type="date" name="event_date" value="{{ old('event_date', ($agenda->event_date ?? now())->format('Y-m-d')) }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Warna Kotak Tanggal</span>
        <select name="badge_color" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          <option value="navy" {{ old('badge_color', $agenda->badge_color) === 'navy' ? 'selected' : '' }}>Navy</option>
          <option value="royal" {{ old('badge_color', $agenda->badge_color) === 'royal' ? 'selected' : '' }}>Royal Blue</option>
          <option value="teal" {{ old('badge_color', $agenda->badge_color) === 'teal' ? 'selected' : '' }}>Teal</option>
          <option value="gold" {{ old('badge_color', $agenda->badge_color) === 'gold' ? 'selected' : '' }}>Gold</option>
        </select>
      </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Jam Pelaksanaan</span>
        <input type="text" name="time_label" value="{{ old('time_label', $agenda->time_label) }}" required placeholder="Pukul 08.00 WIB" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Lokasi</span>
        <input type="text" name="location" value="{{ old('location', $agenda->location) }}" required placeholder="Aula Utama / Masjid Al-Hikmah" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Keterangan Tambahan (Opsional)</span>
      <textarea name="description" rows="3" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('description', $agenda->description) }}</textarea>
    </label>

    <label class="inline-flex items-center gap-2 cursor-pointer">
      <input type="checkbox" name="is_published" value="1" {{ old('is_published', $agenda->is_published) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
      <span class="font-label text-label-lg text-primary-navy">Tampilkan di portal publik</span>
    </label>

    <div class="pt-2">
      <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy">Simpan Agenda</button>
    </div>
  </form>
</div>
@endsection
