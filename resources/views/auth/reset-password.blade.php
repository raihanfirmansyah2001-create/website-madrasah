@extends('layouts.auth')

@section('title', 'Reset Kata Sandi — Admin CMS')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-light-surface p-8 shadow-2xl border border-light-outline-variant/40 flex flex-col gap-6">
  <div class="text-center">
    <h1 class="font-headline text-headline-md text-primary-navy">Atur Ulang Kata Sandi</h1>
    <p class="font-body text-body-md text-light-on-surface-variant mt-1">Buat kata sandi baru minimal 8 karakter.</p>
  </div>

  @if($errors->any())
    <div class="rounded-lg bg-error/10 px-4 py-3 font-body text-body-md text-error">{{ $errors->first() }}</div>
  @endif

  <form action="{{ route('admin.password.update') }}" method="POST" class="flex flex-col gap-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Email</span>
      <input type="email" name="email" value="{{ old('email', $email) }}" required class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
    </label>
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Kata Sandi Baru</span>
      <input type="password" name="password" required minlength="8" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
    </label>
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Konfirmasi Kata Sandi</span>
      <input type="password" name="password_confirmation" required minlength="8" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
    </label>
    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-royal-blue px-6 py-3 font-label text-label-lg text-on-royal-blue shadow-md hover:bg-primary-navy transition-colors">
      <span>Simpan Kata Sandi Baru</span>
    </button>
  </form>
</div>
@endsection
