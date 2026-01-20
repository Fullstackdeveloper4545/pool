<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PoolVision') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white text-gray-900">

    <!-- Header -->
    @if (!request()->routeIs('designer'))
        <x-header />
    @endif


    <!-- Page Content -->
    <main class="min-h-screen relative overflow-hidden">
        @yield('content')
    </main>

    <!-- Footer (optional but recommended) -->
    {{-- <x-footer /> --}}

</body>
</html>
