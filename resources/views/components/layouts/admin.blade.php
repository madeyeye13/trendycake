@props(['title' => null])

<!DOCTYPE html>
<html lang="en" class="{{ request()->cookie('admin_theme', 'dark') === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? "{$title} | Admin" : 'Admin' }} — Trendy Cake Affairs</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    x-data
    @toast-now.window="$store.toast.push($event.detail.type, $event.detail.message)"
    class="bg-[var(--color-surface-alt)] text-[var(--color-ink)] font-sans"
    @if(session('toast'))
        x-init="$store.toast.push('{{ session('toast')['type'] }}', '{{ session('toast')['message'] }}')"
    @endif
>
    <x-partials.toast-container />

    <div class="flex min-h-screen">
        <x-partials.admin.sidebar />

        <div class="flex-1 flex flex-col min-w-0">
            <x-partials.admin.topbar />

            <main class="flex-1 p-4 lg:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>