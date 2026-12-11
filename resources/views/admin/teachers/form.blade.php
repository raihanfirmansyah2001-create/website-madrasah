@extends('layouts.admin')

@section('title', $teacher->exists ? 'Edit Data Guru' : 'Tambah Guru & Tendik')
@section('page_title', $teacher->exists ? 'Edit Guru & Tendik' : 'Tambah Guru & Tendik')

@section('header_actions')
  <a href="{{ route('admin.teachers.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="max-w-4xl">
  <form action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf
    @if($teacher->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Nama Lengkap & Gelar</span>
        <input type="text" name="full_name" value="{{ old('full_name', $teacher->full_name) }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">NIP / NUPTK (Opsional)</span>
        <input type="text" name="nip" value="{{ old('nip', $teacher->nip) }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Jabatan</span>
        <input type="text" name="position" value="{{ old('position', $teacher->position) }}" required placeholder="Guru Matematika & Pembina KSM" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Kategori</span>
        <select name="category" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
          <option value="pimpinan" {{ old('category', $teacher->category) === 'pimpinan' ? 'selected' : '' }}>Pimpinan Madrasah</option>
          <option value="guru" {{ old('category', $teacher->category) === 'guru' ? 'selected' : '' }}>Guru Mata Pelajaran</option>
          <option value="tendik" {{ old('category', $teacher->category) === 'tendik' ? 'selected' : '' }}>Tenaga Kependidikan</option>
        </select>
      </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Bidang Keahlian / Keterangan</span>
        <input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization) }}" placeholder="Al-Qur'an Hadits & Tahfidz Bersanad" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Urutan Tampil</span>
        <input type="number" name="sort_order" value="{{ old('sort_order', $teacher->sort_order ?? 10) }}" min="0" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Foto Profil</span>
      <input type="file" name="photo" accept="image/*" class="rounded-md border border-light-outline-variant px-4 py-2 font-body text-body-md">
    </label>

    <label class="inline-flex items-center gap-2 cursor-pointer">
      <input type="checkbox" name="is_active" value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
      <span class="font-label text-label-lg text-primary-navy">Status Aktif (Ditampilkan di website)</span>
    </label>

    <div class="pt-2">
      <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy">Simpan Data Pendidik</button>
    </div>
  </form>
</div>
@endsection
