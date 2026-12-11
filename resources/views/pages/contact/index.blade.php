@extends('layouts.public')

@section('title', 'Kontak dan Lokasi — Madrasah Al-Hikmah')

@section('content')
  <section class="py-12 lg:py-16 bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-10">
      <div class="lg:col-span-5 flex flex-col gap-6">
        <div>
          <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">HUBUNGI KAMI</span>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy mt-2">Kontak & Lokasi Madrasah</h1>
        </div>
        <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant/60 p-6 flex flex-col gap-4">
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-royal-blue" aria-hidden="true">location_on</span>
            <div><p class="font-title text-title-md text-primary-navy">Alamat Kampus</p><p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['address_full'] ?? 'Jl. Pendidikan Islam No. 45, Sleman, DI Yogyakarta 55281' }}</p></div>
          </div>
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-royal-blue" aria-hidden="true">call</span>
            <div><p class="font-title text-title-md text-primary-navy">Telepon & WhatsApp</p><p class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $settings['phone'] ?? '(0274) 558-2190' }} / {{ $settings['whatsapp'] ?? '0812-3456-7890' }}</p></div>
          </div>
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-royal-blue" aria-hidden="true">mail</span>
            <div><p class="font-title text-title-md text-primary-navy">Email Resmi</p><p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['email'] ?? 'info@madrasahalhikmah.sch.id' }}</p></div>
          </div>
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-royal-blue" aria-hidden="true">schedule</span>
            <div><p class="font-title text-title-md text-primary-navy">Jam Layanan</p><p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['service_hours'] ?? 'Senin – Jumat, 07.00 – 15.00 WIB' }}</p></div>
          </div>
        </div>

        @if(!empty($settings['maps_embed_url']))
          <div class="rounded-2xl overflow-hidden border border-light-outline-variant/60 shadow-sm h-64">
            <iframe src="{{ $settings['maps_embed_url'] }}" title="Peta Lokasi Madrasah Al-Hikmah" class="w-full h-full border-0" loading="lazy"></iframe>
          </div>
        @endif
      </div>

      <div class="lg:col-span-7">
        <form action="{{ route('contact.store') }}" method="POST" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
          @csrf
          <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="off">
          <h2 class="font-headline text-headline-md text-primary-navy">Kirim Pesan kepada Kami</h2>

          @if(session('success'))
            <div class="rounded-xl border border-teal/40 bg-tertiary-95/70 px-4 py-3 font-label text-label-lg text-teal-deep">{{ session('success') }}</div>
          @endif
          @if($errors->any())
            <div class="rounded-xl border border-error/30 bg-error/10 px-4 py-3 font-body text-body-md text-error">{{ $errors->first() }}</div>
          @endif

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-lg text-primary-navy">Nama Lengkap</span>
              <input type="text" name="sender_name" value="{{ old('sender_name') }}" required placeholder="Nama Anda" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
            </label>
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-lg text-primary-navy">Email / No. WhatsApp</span>
              <input type="text" name="sender_contact" value="{{ old('sender_contact') }}" required placeholder="Kontak yang dapat dihubungi" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
            </label>
          </div>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-primary-navy">Subjek</span>
            <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Informasi PPDB / Kunjungan / Umum" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-lg text-primary-navy">Pesan</span>
            <textarea name="message" rows="5" required placeholder="Tuliskan pertanyaan atau pesan Anda..." class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">{{ old('message') }}</textarea>
          </label>
          <div>
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-royal-blue px-8 py-3.5 font-label text-label-lg text-on-royal-blue shadow-md hover:bg-primary-navy transition-colors">
              <span>Kirim Pesan</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
@endsection
