@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Identitas & Konfigurasi Website')

@section('content')
<div class="max-w-4xl">
  <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-light-surface p-6 sm:p-8 border border-light-outline-variant/60 shadow-sm flex flex-col gap-5">
    @csrf @method('PUT')

    <h2 class="font-title text-title-md text-primary-navy">Identitas Dasar Madrasah</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Nama Madrasah</span>
        <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? 'Madrasah Al-Hikmah') }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Tagline Resmi</span>
        <input type="text" name="school_tagline" value="{{ old('school_tagline', $settings['school_tagline'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Email Resmi</span>
        <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Telepon</span>
        <input type="tel" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Nomor WhatsApp</span>
        <input type="text" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Jam Layanan</span>
        <input type="text" name="service_hours" value="{{ old('service_hours', $settings['service_hours'] ?? '') }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Alamat Singkat (Beranda)</span>
        <input type="text" name="address_short" value="{{ old('address_short', $settings['address_short'] ?? '') }}" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-lg text-primary-navy">Logo Madrasah (Opsional)</span>
        <input type="file" name="school_logo" accept="image/*" class="rounded-md border border-light-outline-variant px-4 py-2 font-body text-body-md">
      </label>
    </div>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Alamat Lengkap Madrasah</span>
      <textarea name="address_full" rows="2" required class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('address_full', $settings['address_full'] ?? '') }}</textarea>
    </label>

    <h2 class="font-title text-title-md text-primary-navy pt-3 border-t border-light-outline-variant/40">Hero Beranda, Peta Lokasi, & Sosial Media</h2>
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Judul Hero Beranda</span>
      <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Subjudul Hero Beranda</span>
      <textarea name="hero_subtitle" rows="2" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
    </label>
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">URL Embed Peta Lokasi (Google Maps / OpenStreetMap)</span>
      <input type="url" name="maps_embed_url" value="{{ old('maps_embed_url', $settings['maps_embed_url'] ?? '') }}" class="rounded-md border border-light-outline-variant px-4 py-2.5 font-body text-body-md">
    </label>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Instagram URL</span>
        <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">YouTube URL</span>
        <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-sm text-primary-navy">Facebook URL</span>
        <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      </label>
    </div>

    <div class="pt-2">
      <button type="submit" class="rounded-full bg-royal-blue px-7 py-3 font-label text-label-lg text-on-royal-blue shadow-sm hover:bg-primary-navy">Simpan Pengaturan</button>
    </div>
  </form>
</div>
@endsection
