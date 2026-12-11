@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi — Admin CMS')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-light-surface p-8 shadow-2xl border border-light-outline-variant/40 flex flex-col gap-6">
  <div class="text-center">
    <h1 class="font-headline text-headline-md text-primary-navy">Lupa Kata Sandi</h1>
    <p class="font-body text-body-md text-light-on-surface-variant mt-1">Masukkan email akun administrator untuk menerima tautan reset kata sandi.</p>
  </div>

  @if(session('success'))
    <div class="rounded-lg bg-tertiary-95 px-4 py-3 font-body text-body-md text-teal-deep">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="rounded-lg bg-error/10 px-4 py-3 font-body text-body-md text-error">{{ $errors->first() }}</div>
  @endif

  <form action="{{ route('admin.password.email') }}" method="POST" class="flex flex-col gap-4">
    @csrf
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-lg text-primary-navy">Email Administrator</span>
      <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@madrasahalhikmah.sch.id" class="rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md">
    </label>
    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-royal-blue px-6 py-3 font-label text-label-lg text-on-royal-blue shadow-md hover:bg-primary-navy transition-colors">
      <span>Kirim Tautan Reset</span>
    </button>
  </form>

  <div class="pt-4 border-t border-light-outline-variant/50 text-center">
    <a href="{{ route('admin.login') }}" class="font-label text-label-sm text-royal-blue hover:text-primary-navy">Kembali ke Halaman Login</a>
  </div>
</div>
@endsection
