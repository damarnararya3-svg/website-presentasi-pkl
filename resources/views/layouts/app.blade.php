<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#FFF5F5">

    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'Website presentasi Laporan Praktik Kerja Lapangan.')">

    <link rel="preload" href="{{ asset('fonts/dm-sans-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/lora-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <script>
        document.documentElement.classList.add('js');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-dvh bg-background text-body antialiased">
    <x-presentation.skip-link />

    @yield('content')

    @stack('scripts')
</body>
</html>
