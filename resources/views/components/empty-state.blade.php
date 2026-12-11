@props(['icon' => 'inbox', 'title' => 'Belum Ada Data', 'description' => 'Data untuk bagian ini belum tersedia saat ini.'])

<div class="rounded-2xl border border-light-outline-variant/60 bg-light-surface-container-low p-10 text-center flex flex-col items-center gap-3">
  <div class="flex h-14 w-14 items-center justify-center rounded-full bg-light-blue text-royal-blue">
    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $icon }}</span>
  </div>
  <h2 class="font-title text-title-md text-primary-navy">{{ $title }}</h2>
  <p class="font-body text-body-md text-light-on-surface-variant max-w-md">{{ $description }}</p>
  {{ $slot }}
</div>
