@extends('layouts.public')

@section('title', 'PPDB Online — ' . ($settings['school_name'] ?? 'Madrasah Al-Hikmah'))

@section('content')
  <section class="bg-light-surface-container-low py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-10">
      <!-- Left Info & Alur -->
      <div class="lg:col-span-5 flex flex-col gap-6">
        <span class="inline-flex w-fit rounded-full bg-gold-soft px-3.5 py-1 font-label text-label-sm text-on-gold-soft">
          Tahun Ajaran {{ $activePeriod?->academic_year ?? '2026/2027' }} {{ $activePeriod ? '• ' . $activePeriod->wave_name : '' }}
        </span>
        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy">Pendaftaran Peserta Didik Baru (PPDB)</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant">Lengkapi formulir pendaftaran daring di samping untuk mendapatkan nomor registrasi dan jadwal observasi calon siswa.</p>

        <div class="rounded-xl bg-light-surface p-6 border border-light-outline-variant/60 flex flex-col gap-4">
          <h2 class="font-title text-title-md text-primary-navy">Alur Pendaftaran</h2>
          <ol class="flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-royal-blue text-on-royal-blue font-label text-label-sm">1</span><span>Mengisi formulir pendaftaran daring</span></li>
            <li class="flex items-center gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-royal-blue text-on-royal-blue font-label text-label-sm">2</span><span>Unggah & verifikasi berkas (KK, Akta, Rapor)</span></li>
            <li class="flex items-center gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-royal-blue text-on-royal-blue font-label text-label-sm">3</span><span>Observasi baca Al-Qur'an & wawancara</span></li>
            <li class="flex items-center gap-3"><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-deep text-on-teal-deep font-label text-label-sm">4</span><span>Pengumuman kelulusan & daftar ulang</span></li>
          </ol>
        </div>

        <div class="rounded-xl bg-light-surface p-5 border border-light-outline-variant/60 flex items-center justify-between gap-4">
          <div>
            <p class="font-title text-title-md text-primary-navy">Sudah Mendaftar?</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Pantau status verifikasi berkas & kelulusan.</p>
          </div>
          <a href="{{ route('ppdb.check-status') }}" class="shrink-0 rounded-full bg-primary-navy px-5 py-2.5 font-label text-label-sm text-on-primary-navy hover:bg-royal-blue transition-colors">Cek Status</a>
        </div>
      </div>

      <!-- Right Form -->
      <div class="lg:col-span-7">
        @if(!$activePeriod)
          <x-empty-state icon="event_busy" title="Pendaftaran PPDB Sedang Ditutup" description="Saat ini tidak ada gelombang pendaftaran PPDB yang aktif. Silakan pantau halaman Pengumuman untuk jadwal pembukaan berikutnya." />
        @else
          <form action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
            @csrf
            <h2 class="font-headline text-headline-md text-primary-navy">Formulir Pendaftaran Siswa Baru</h2>

            @if($errors->any())
              <div class="rounded-xl border border-error/30 bg-error/10 px-4 py-3 text-error font-body text-body-md">
                <p class="font-label text-label-lg mb-1">Mohon perbaiki isian berikut:</p>
                <ul class="list-disc pl-5">
                  @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
              </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Nama Lengkap Calon Siswa *</span>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Sesuai akta kelahiran" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">NISN (10 Digit) *</span>
                <input type="text" name="nisn" value="{{ old('nisn') }}" required maxlength="10" inputmode="numeric" placeholder="10 digit NISN" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">NIK Calon Siswa (16 Digit)</span>
                <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" placeholder="16 digit NIK (opsional)" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Jenis Kelamin *</span>
                <select name="gender" required class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
                  <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Tempat Lahir *</span>
                <input type="text" name="birth_place" value="{{ old('birth_place') }}" required placeholder="Kabupaten / Kota lahir" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Tanggal Lahir *</span>
                <input type="date" name="birth_date" value="{{ old('birth_date') }}" required class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Asal Sekolah *</span>
                <input type="text" name="origin_school" value="{{ old('origin_school') }}" required placeholder="Nama SD / MI asal" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Jalur Pendaftaran *</span>
                <select name="track" required class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
                  <option value="reguler" {{ old('track') === 'reguler' ? 'selected' : '' }}>Reguler</option>
                  <option value="prestasi" {{ old('track') === 'prestasi' ? 'selected' : '' }}>Jalur Prestasi Akademik</option>
                  <option value="tahfidz" {{ old('track') === 'tahfidz' ? 'selected' : '' }}>Jalur Tahfidz Al-Qur'an</option>
                </select>
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Nama Orang Tua / Wali *</span>
                <input type="text" name="parent_name" value="{{ old('parent_name') }}" required placeholder="Nama lengkap ayah/ibu" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-primary-navy">Nomor WhatsApp Aktif *</span>
                <input type="tel" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required inputmode="numeric" placeholder="08xxxxxxxxxx" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
              </label>
            </div>

            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-lg text-primary-navy">Alamat Lengkap *</span>
              <textarea name="address" rows="3" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kabupaten/Kota" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">{{ old('address') }}</textarea>
            </label>

            <div class="pt-3 border-t border-light-outline-variant/50 flex flex-col gap-4">
              <h3 class="font-title text-title-md text-primary-navy">Unggah Berkas Persyaratan (PDF / JPG / PNG, Maks 2 MB)</h3>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-primary-navy">Pas Foto 3x4 (JPG/PNG)</span>
                  <input type="file" name="doc_photo" accept=".jpg,.jpeg,.png" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
                </label>
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-primary-navy">Kartu Keluarga (KK)</span>
                  <input type="file" name="doc_kk" accept=".pdf,.jpg,.jpeg,.png" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
                </label>
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-primary-navy">Akta Kelahiran</span>
                  <input type="file" name="doc_akta" accept=".pdf,.jpg,.jpeg,.png" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
                </label>
                <label class="flex flex-col gap-1">
                  <span class="font-label text-label-sm text-primary-navy">Rapor / Surat Keterangan Lulus</span>
                  <input type="file" name="doc_rapor" accept=".pdf,.jpg,.jpeg,.png" class="rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md">
                </label>
              </div>
            </div>

            <div class="pt-2">
              <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-royal-blue px-8 py-3.5 font-label text-label-lg text-on-royal-blue shadow-md hover:bg-primary-navy transition-colors">
                <span>Kirim Pendaftaran PPDB</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
              </button>
            </div>
          </form>
        @endif
      </div>
    </div>
  </section>
@endsection
