@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'ogImage' => null,
])

@php
    $seo = app(\App\Settings\SeoSettings::class);
    $general = app(\App\Settings\GeneralSettings::class);

    $pageTitle = $title ? "{$title} | {$general->site_name}" : $seo->default_meta_title;
    $pageDescription = $description ?? $seo->default_meta_description;
    $pageKeywords = $keywords ?? implode(', ', $seo->default_keywords);
    $pageOgImage = $ogImage ?? $seo->default_og_image;
@endphp

<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($pageOgImage)
        <meta property="og:image" content="{{ asset($pageOgImage) }}">
    @endif

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">

    <link rel="canonical" href="{{ url()->current() }}">

    @if($general->favicon_path)
        <link rel="icon" href="{{ asset($general->favicon_path) }}">
    @else
        <link rel="icon" href="{{ asset('images/logo.png') }}">
    @endif

    {{-- Per-page JSON-LD schema slot --}}
    {!! $schema ?? '' !!}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    x-data
    @toast-now.window="$store.toast.push($event.detail.type, $event.detail.message)"
    class="bg-[var(--color-surface)] text-[var(--color-ink)] font-sans min-h-screen flex flex-col"
>

    <x-partials.toast-container />

    <x-partials.storefront.header />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <livewire:storefront.quick-view />

    <x-partials.storefront.footer />

    @livewireScripts
</body>
</html>