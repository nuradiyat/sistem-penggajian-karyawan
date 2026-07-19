<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Sistem Informasi Penggajian')
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Informasi Penggajian Karyawan">
    <meta name="author" content="Muhammad Nuradiyat">

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body class="bg-gray-100 font-[Poppins]">

    {{-- Navbar --}}
    @include('layouts.partials.navbar')

    <div class="flex">

        {{-- Sidebar --}}
        @if (auth()->user()->role === 'Administrator')
            @include('layouts.partials.sidebar-admin')
        @elseif(auth()->user()->role === 'Pimpinan')
            @include('layouts.partials.sidebar-pimpinan')
        @endif

        {{-- Main Content --}}
        <main class="flex-1 lg:ml-64 mt-16 min-h-screen">

            <div class="p-6">

                {{-- Alert --}}
                @include('layouts.partials.alert')

                {{-- Breadcrumb --}}
                @hasSection('breadcrumb')
                    <div class="mb-4">
                        @yield('breadcrumb')
                    </div>
                @endif

                {{-- Header Halaman --}}
                @hasSection('page-title')

                    <div class="mb-6">

                        <h1 class="text-3xl font-bold text-gray-800">
                            @yield('page-title')
                        </h1>

                        @hasSection('page-description')
                            <p class="mt-1 text-gray-500">
                                @yield('page-description')
                            </p>
                        @endif

                    </div>

                @endif

                {{-- Content --}}
                @yield('content')

            </div>

            {{-- Footer --}}
            @include('layouts.partials.footer')

        </main>

    </div>

    @stack('scripts')

</body>

</html>