<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login | Trendy Cake Affairs</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    class="bg-[var(--color-surface)] text-[var(--color-ink)] font-sans min-h-screen flex items-center justify-center px-4"
    @if(session('toast'))
        x-data
        x-init="$store.toast.push('{{ session('toast')['type'] }}', '{{ session('toast')['message'] }}')"
    @endif
>

    <x-partials.toast-container />

    {{ $slot }}

    @livewireScripts
</body>
</html>