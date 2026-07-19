<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Login')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Informasi Penggajian Karyawan">

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-100 font-[Poppins]">

    <div class="min-h-screen flex items-center justify-center p-6">

        {{-- Background --}}
        <div class="absolute inset-0 overflow-hidden -z-10">

            <div class="absolute -top-48 -left-48 w-96 h-96 rounded-full bg-blue-300 opacity-20 blur-3xl">
            </div>

            <div class="absolute bottom-0 right-0 w-[450px] h-[450px] rounded-full bg-indigo-300 opacity-20 blur-3xl">
            </div>

        </div>

        <div class="w-full max-w-md">

            @yield('content')

        </div>

    </div>

    @stack('scripts')

</body>

</html>