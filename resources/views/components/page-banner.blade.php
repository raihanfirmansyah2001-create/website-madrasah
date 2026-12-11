@props(['eyebrow', 'title', 'subtitle' => null, 'breadcrumbs' => []])

<section class="bg-gradient-to-br from-light-blue via-light-surface to-primary-95 py-12 lg:py-16 border-b border-light-outline-variant/40">
  <div class="max-w-7xl mx-auto px-gutter-md sm:px-page-margin">
    @if(!empty($breadcrumbs))
      <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-label text-label-sm text-light-on-surface-variant mb-4">
        <a href="{{ route('home') }}" class="hover:text-royal-blue">Beranda</a>
        @foreach($breadcrumbs as $crumb)
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
          @if(!empty($crumb['url']))
            <a href="{{ $crumb['url'] }}" class="hover:text-royal-blue">{{ $crumb['label'] }}</a>
          @else
            <span class="text-primary-navy">{{ $crumb['label'] }}</span>
          @endif
        @endforeach
      </nav>
    @endif

    @if($eyebrow)
      <span class="font-label text-label-sm uppercase tracking-wider text-royal-blue">{{ $eyebrow }}</span>
    @endif
    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-primary-navy mt-2 mb-3">{{ $title }}</h1>
    @if($subtitle)
      <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">{{ $subtitle }}</p>
    @endif
    {{ $slot }}
  </div>
</section>
