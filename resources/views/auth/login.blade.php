@extends('layouts.auth')

@section('title', 'Login Admin — CMS Madrasah Al-Hikmah')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-light-surface p-8 shadow-2xl border border-light-outline-variant/40 flex flex-col gap-6">
  <div class="flex flex-col items-center text-center gap-3">
    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-primary-navy text-on-primary-navy shadow-md">
      <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M12 3L4 7V12C4 16.97 7.41 21.56 12 22.75C16.59 21.56 20 16.97 20 12V7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
        <path d="M8.5 11.5L12 9.5L15.5 11.5V15.5C14.4 14.9 13.2 14.7 12 15.2C10.8 14.7 9.6 14.9 8.5 15.5V11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"></path>
      </svg>
    </div>
    <div>
      <h1 class="font-headline text-headline-md text-primary-navy">Portal Admin Madrasah</h1>
      <p class="font-body text-body-md text-light-on-surface-variant mt-1">Masuk ke Sistem Informasi & CMS {{ $siteSettings['school_name'] ?? 'Madrasah Al-Hikmah' }}</p>
    </div>
  </div>

  @if(session('success'))
    <div class="rounded-lg bg-tertiary-95 px-4 py-3 font-body text-body-md text-teal-deep">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="rounded-lg bg-error/10 px-4 py-3 font-body text-body-md text-error">
      {{ $errors->first() }}
    </div>
  @endif

  <form action="{{ route('admin.login.attempt') }}" method="POST" class="flex flex-col gap-4">
    @csrf
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Email Administrator</span>
      <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@madrasahalhikmah.sch.id" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface focus:border-royal-blue focus:ring-royal-blue">
    </label>
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Kata Sandi</span>
      <input type="password" name="password" required placeholder="Masukkan kata sandi" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface focus:border-royal-blue focus:ring-royal-blue">
    </label>
    <div class="flex items-center justify-between text-body-md">
      <label class="inline-flex items-center gap-2 text-light-on-surface-variant cursor-pointer">
        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue focus:ring-royal-blue">
        <span>Ingat perangkat ini</span>
      </label>
      <a href="{{ route('admin.password.request') }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Lupa sandi?</a>
    </div>
    <button type="submit" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-full bg-royal-blue px-6 py-3 font-label text-label-lg text-on-royal-blue shadow-md hover:bg-primary-navy transition-colors">
      <span>Masuk ke Dashboard</span>
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
    </button>
  </form>

  <div class="pt-4 border-t border-light-outline-variant/50 text-center">
    <a href="{{ route('home') }}" class="font-label text-label-sm text-light-on-surface-variant hover:text-royal-blue">Kembali ke Website Utama</a>
  </div>
</div>
@endsection
