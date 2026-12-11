@extends('layouts.public')

@section('title', $page->title . ' — Madrasah Al-Hikmah')
@section('meta_description', $page->meta_description ?: $page->excerpt)

@section('content')
  <x-page-banner
    eyebrow="INFORMASI MADRASAH"
    :title="$page->title"
    :subtitle="$page->subtitle"
    :breadcrumbs="[['label' => $page->title]]"
  />

  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-4xl mx-auto px-gutter-md sm:px-page-margin">
      @if($page->banner_url)
        <img src="{{ $page->banner_url }}" alt="{{ $page->title }}" class="w-full h-72 object-cover rounded-2xl shadow-md mb-8">
      @endif
      <div class="prose-madrasah">
        {!! $page->content !!}
      </div>
    </div>
  </section>
@endsection
