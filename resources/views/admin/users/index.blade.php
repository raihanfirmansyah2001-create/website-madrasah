@extends('layouts.admin')

@section('title', 'Manajemen Admin & Role')
@section('page_title', 'Manajemen Pengguna Admin & Hak Akses')

@section('header_actions')
  <a href="{{ route('admin.logs.index') }}" class="rounded-full bg-light-blue px-4 py-2 font-label text-label-sm text-primary-navy hover:bg-primary-90">Lihat Log Aktivitas</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
  <form action="{{ route('admin.users.store') }}" method="POST" class="lg:col-span-4 rounded-2xl bg-light-surface p-6 border border-light-outline-variant/60 shadow-sm flex flex-col gap-4 h-fit">
    @csrf
    <h2 class="font-title text-title-md text-primary-navy">Tambah Operator / Admin Baru</h2>
    <input type="text" name="name" required placeholder="Nama Lengkap" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
    <input type="email" name="email" required placeholder="operator@madrasahalhikmah.sch.id" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
    <input type="password" name="password" required minlength="8" placeholder="Kata sandi (min 8 karakter)" class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
    <select name="role" required class="rounded-md border border-light-outline-variant px-3.5 py-2 font-body text-body-md">
      <option value="admin_humas">Admin Humas & Konten</option>
      <option value="panitia_ppdb">Panitia PPDB</option>
      <option value="super_admin">Super Admin</option>
    </select>
    <button type="submit" class="rounded-full bg-royal-blue px-6 py-2.5 font-label text-label-lg text-on-royal-blue hover:bg-primary-navy">Buat Akun Admin</button>
  </form>

  <div class="lg:col-span-8 rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Pengguna</th>
          <th class="px-5 py-3.5">Role & Status</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @foreach($users as $u)
          <tr>
            <td class="px-5 py-3.5">
              <p class="font-medium text-primary-navy">{{ $u->name }}</p>
              <p class="font-label text-label-sm text-light-on-surface-variant">{{ $u->email }}</p>
            </td>
            <td class="px-5 py-3.5">
              <form action="{{ route('admin.users.update', $u) }}" method="POST" class="flex flex-wrap items-center gap-2">
                @csrf @method('PUT')
                <input type="hidden" name="name" value="{{ $u->name }}">
                <input type="hidden" name="email" value="{{ $u->email }}">
                <select name="role" class="rounded border border-light-outline-variant px-2 py-1 text-body-md">
                  <option value="super_admin" {{ $u->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                  <option value="admin_humas" {{ $u->role === 'admin_humas' ? 'selected' : '' }}>Admin Humas</option>
                  <option value="panitia_ppdb" {{ $u->role === 'panitia_ppdb' ? 'selected' : '' }}>Panitia PPDB</option>
                </select>
                <label class="inline-flex items-center gap-1 text-label-sm">
                  <input type="checkbox" name="is_active" value="1" {{ $u->is_active ? 'checked' : '' }} class="rounded border-light-outline-variant text-royal-blue">
                  <span>Aktif</span>
                </label>
                <button type="submit" class="font-label text-label-sm text-royal-blue">Simpan</button>
              </form>
            </td>
            <td class="px-5 py-3.5 text-right">
              @if($u->id !== auth()->id())
                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus akun admin ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-label text-label-sm text-error">Hapus</button>
                </form>
              @else
                <span class="font-label text-label-sm text-light-on-surface-variant">Anda</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
