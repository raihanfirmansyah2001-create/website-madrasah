@extends('layouts.admin')

@section('title', 'Log Aktivitas Admin')
@section('page_title', 'Audit Log Aktivitas CMS')

@section('header_actions')
  <a href="{{ route('admin.users.index') }}" class="font-label text-label-sm text-royal-blue">Kembali ke Manajemen Admin</a>
@endsection

@section('content')
  <div class="rounded-xl bg-light-surface border border-light-outline-variant/60 shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
        <tr>
          <th class="px-5 py-3.5">Waktu</th>
          <th class="px-5 py-3.5">Admin</th>
          <th class="px-5 py-3.5">Aksi</th>
          <th class="px-5 py-3.5">Keterangan</th>
          <th class="px-5 py-3.5">IP</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant/40 font-body text-body-md">
        @forelse($logs as $log)
          <tr>
            <td class="px-5 py-3 tabular-nums whitespace-nowrap">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
            <td class="px-5 py-3 font-medium text-primary-navy">{{ $log->user?->name ?? 'Sistem' }}</td>
            <td class="px-5 py-3"><span class="rounded-full bg-light-blue px-2.5 py-0.5 font-label text-label-sm text-primary-navy">{{ $log->action }}</span></td>
            <td class="px-5 py-3">{{ $log->description }}</td>
            <td class="px-5 py-3 tabular-nums text-light-on-surface-variant">{{ $log->ip_address }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-5 py-6 text-center text-light-on-surface-variant">Belum ada catatan aktivitas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div>{{ $logs->links() }}</div>
@endsection
