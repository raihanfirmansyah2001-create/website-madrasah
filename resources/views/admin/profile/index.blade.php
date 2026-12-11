@extends('layouts.admin')

@section('title', 'Kelola Profil Madrasah')
@section('page_title', 'Profil Kelembagaan Madrasah')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Tabs Navigation -->
  <div class="flex flex-wrap gap-2">
    @php
      $tabs = [
        'identity' => 'Sambutan, Identitas & Statistik',
        'history' => 'Sejarah Madrasah',
        'vision' => 'Visi, Misi & Nilai Inti',
        'structure' => 'Struktur Organisasi',
        'facilities' => 'Fasilitas Madrasah',
      ];
    @endphp
    @foreach($tabs as $key => $label)
      <a href="{{ route('admin.profile.index', ['tab' => $key]) }}" class="rounded-full px-4 py-2 font-label text-label-sm transition-colors {{ $tab === $key ? 'bg-primary-navy text-on-primary-navy shadow-sm' : 'bg-light-surface border border-light-outline-variant text-primary-navy hover:bg-light-blue' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>

  @if($tab === 'identity')
    <form action="{{ route('admin.profile.identity.update') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5 max-w-5xl">
      @csrf @method('PUT')
      <h2 class="font-title text-title-md text-primary-navy">Identitas Lembaga & Sambutan Kepala Madrasah</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">NSM / NPSN</span>
          <input type="text" name="nsm_npsn" value="{{ old('nsm_npsn', $settings['nsm_npsn'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Status Akreditasi</span>
          <input type="text" name="accreditation" value="{{ old('accreditation', $settings['accreditation'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Kurikulum</span>
          <input type="text" name="curriculum_name" value="{{ old('curriculum_name', $settings['curriculum_name'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Tahun Berdiri</span>
          <input type="text" name="founded_year" value="{{ old('founded_year', $settings['founded_year'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5 sm:col-span-2">
          <span class="font-label text-label-sm text-primary-navy">Penyelenggara / Yayasan</span>
          <input type="text" name="foundation_name" value="{{ old('foundation_name', $settings['foundation_name'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-light-outline-variant/40">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Nama Kepala Madrasah</span>
          <input type="text" name="principal_name" value="{{ old('principal_name', $settings['principal_name'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Jabatan</span>
          <input type="text" name="principal_title" value="{{ old('principal_title', $settings['principal_title'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Foto Kepala Madrasah</span>
          <input type="file" name="principal_photo" accept="image/*" class="rounded-md border border-light-outline-variant px-3 py-1.5 font-body text-body-md">
        </label>
      </div>

      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Judul Sambutan</span>
        <input type="text" name="greeting_headline" value="{{ old('greeting_headline', $settings['greeting_headline'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Isi Sambutan Paragraf 1</span>
        <textarea name="greeting_p1" rows="3" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">{{ old('greeting_p1', $settings['greeting_p1'] ?? '') }}</textarea>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Isi Sambutan Paragraf 2</span>
        <textarea name="greeting_p2" rows="3" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">{{ old('greeting_p2', $settings['greeting_p2'] ?? '') }}</textarea>
      </label>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 border-t border-light-outline-variant/40">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Statistik Pengalaman</span>
          <input type="text" name="stat_experience_value" value="{{ old('stat_experience_value', $settings['stat_experience_value'] ?? '25+') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Statistik Siswa</span>
          <input type="text" name="stat_students_value" value="{{ old('stat_students_value', $settings['stat_students_value'] ?? '1.200+') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Statistik Guru</span>
          <input type="text" name="stat_teachers_value" value="{{ old('stat_teachers_value', $settings['stat_teachers_value'] ?? '50+') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-sm text-primary-navy">Statistik Komitmen</span>
          <input type="text" name="stat_commitment_value" value="{{ old('stat_commitment_value', $settings['stat_commitment_value'] ?? '100%') }}" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        </label>
      </div>

      <div class="pt-2">
        <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Simpan Profil Lembaga</button>
      </div>
    </form>
  @elseif($tab === 'history')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <form action="{{ route('admin.profile.history.store') }}" method="POST" class="lg:col-span-4 rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4 h-fit">
        @csrf
        <h2 class="font-title text-title-md text-primary-navy">Tambah Milestone Sejarah</h2>
        <input type="text" name="year_label" required placeholder="Tahun (misal: 2026)" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <input type="text" name="title" required placeholder="Judul Tonggak Sejarah" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <textarea name="description" rows="3" required placeholder="Uraian peristiwa..." class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md"></textarea>
        <select name="badge_color" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          <option value="navy">Navy</option><option value="royal">Royal Blue</option><option value="teal">Teal</option><option value="gold">Gold</option>
        </select>
        <input type="number" name="sort_order" value="5" min="0" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue">Tambah Milestone</button>
      </form>
      <div class="lg:col-span-8 flex flex-col gap-4">
        @foreach($histories as $h)
          <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 flex items-start justify-between gap-4">
            <div>
              <span class="font-headline text-title-md text-royal-blue tabular-nums">{{ $h->year_label }}</span>
              <h3 class="font-title text-title-md text-primary-navy">{{ $h->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $h->description }}</p>
            </div>
            <form action="{{ route('admin.profile.history.destroy', $h) }}" method="POST" onsubmit="return confirm('Hapus milestone ini?')">@csrf @method('DELETE')<button class="font-label text-label-sm text-error">Hapus</button></form>
          </div>
        @endforeach
      </div>
    </div>
  @elseif($tab === 'vision')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <form action="{{ route('admin.profile.vision.store') }}" method="POST" class="lg:col-span-4 rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4 h-fit">
        @csrf
        <h2 class="font-title text-title-md text-primary-navy">Tambah Visi / Misi / Nilai Inti</h2>
        <select name="type" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          <option value="mission">Misi Madrasah</option>
          <option value="core_value">Nilai Inti</option>
          <option value="vision">Visi Utama</option>
        </select>
        <input type="text" name="title" required placeholder="Judul Poin" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <textarea name="description" rows="3" required placeholder="Deskripsi lengkap..." class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md"></textarea>
        <input type="text" name="icon_name" value="menu_book" placeholder="Ikon Material Symbols" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <select name="accent_color" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          <option value="royal">Royal Blue</option><option value="teal">Teal</option><option value="gold">Gold</option><option value="navy">Navy</option>
        </select>
        <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue">Simpan Item</button>
      </form>
      <div class="lg:col-span-8 flex flex-col gap-4">
        @foreach($visions as $v)
          <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 flex items-start justify-between gap-4">
            <div>
              <span class="rounded-full bg-light-blue px-2.5 py-0.5 font-label text-label-sm text-primary-navy uppercase">{{ $v->type }}</span>
              <h3 class="font-title text-title-md text-primary-navy mt-1">{{ $v->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $v->description }}</p>
            </div>
            <form action="{{ route('admin.profile.vision.destroy', $v) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">@csrf @method('DELETE')<button class="font-label text-label-sm text-error">Hapus</button></form>
          </div>
        @endforeach
      </div>
    </div>
  @elseif($tab === 'structure')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <form action="{{ route('admin.profile.structure.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-4 rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4 h-fit">
        @csrf
        <h2 class="font-title text-title-md text-primary-navy">Tambah Pengurus Struktur</h2>
        <select name="level" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          <option value="1">Level 1 (Yayasan / Komite)</option>
          <option value="2">Level 2 (Kepala Madrasah)</option>
          <option value="3" selected>Level 3 (Wakamad / Kepala TU)</option>
        </select>
        <input type="text" name="unit_label" required placeholder="Label Unit (misal: WAKAMAD KURIKULUM)" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <input type="text" name="person_name" required placeholder="Nama Pejabat" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <input type="text" name="role_description" placeholder="Tugas / Keterangan Singkat" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <select name="accent_color" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
          <option value="royal">Royal Blue</option><option value="teal">Teal</option><option value="navy">Navy</option><option value="gold">Gold</option>
        </select>
        <input type="file" name="photo" accept="image/*" class="rounded-md border border-light-outline-variant px-3 py-1.5 font-body text-body-md">
        <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue">Tambah Pengurus</button>
      </form>
      <div class="lg:col-span-8 flex flex-col gap-4">
        @foreach($structures as $s)
          <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 flex items-center justify-between gap-4">
            <div>
              <span class="font-label text-label-sm text-royal-blue">Level {{ $s->level }} • {{ $s->unit_label }}</span>
              <h3 class="font-title text-title-md text-primary-navy">{{ $s->person_name }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $s->role_description }}</p>
            </div>
            <form action="{{ route('admin.profile.structure.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus pengurus ini?')">@csrf @method('DELETE')<button class="font-label text-label-sm text-error">Hapus</button></form>
          </div>
        @endforeach
      </div>
    </div>
  @elseif($tab === 'facilities')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <form action="{{ route('admin.profile.facility.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-4 rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4 h-fit">
        @csrf
        <h2 class="font-title text-title-md text-primary-navy">Tambah Fasilitas Madrasah</h2>
        <input type="text" name="name" required placeholder="Nama Fasilitas" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <input type="text" name="capacity_label" placeholder="Kapasitas (misal: 40 Unit PC)" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
        <textarea name="description" rows="3" required placeholder="Deskripsi fasilitas..." class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md"></textarea>
        <input type="file" name="image" required accept="image/*" class="rounded-md border border-light-outline-variant px-3 py-1.5 font-body text-body-md">
        <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue">Tambah Fasilitas</button>
      </form>
      <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($facilities as $fac)
          <div class="rounded-xl overflow-hidden bg-light-surface border border-light-outline-variant/60 shadow-sm">
            <img src="{{ $fac->image_url }}" alt="{{ $fac->name }}" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col gap-2">
              <h3 class="font-title text-title-md text-primary-navy">{{ $fac->name }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $fac->description }}</p>
              <form action="{{ route('admin.profile.facility.destroy', $fac) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">@csrf @method('DELETE')<button class="font-label text-label-sm text-error">Hapus</button></form>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
