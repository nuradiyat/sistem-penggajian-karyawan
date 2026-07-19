@extends('layouts.app')

@section('title', 'Detail Potongan')

@section('page-title', 'Detail Potongan')

@section('page-description')
    Menampilkan informasi lengkap data potongan gaji.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
            Dashboard
        </a>

        <span>/</span>

        <a href="{{ route('deductions.index') }}" class="hover:text-blue-600">
            Data Potongan
        </a>

        <span>/</span>

        <span class="font-medium text-blue-600">
            Detail Potongan
        </span>

    </nav>

@endsection

@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

            <div class="p-8 text-center">

                <div class="w-28 h-28 mx-auto rounded-full bg-red-100 flex items-center justify-center">

                    <span class="text-5xl">💳</span>

                </div>

                <h2 class="mt-5 text-2xl font-bold text-gray-800">
                    {{ $deduction->name }}
                </h2>

                <span class="inline-flex mt-4 px-4 py-2 rounded-full bg-red-100 text-red-700 text-sm font-medium">
                    Potongan Gaji
                </span>

            </div>

        </div>

        {{-- Detail --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200">

            <div class="px-6 py-5 border-b">

                <h2 class="text-xl font-semibold text-gray-800">
                    Informasi Potongan
                </h2>

            </div>

            <div class="p-6 space-y-8">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <p class="text-sm text-gray-500">
                            Nama Potongan
                        </p>

                        <p class="mt-2 text-lg font-semibold text-gray-800">
                            {{ $deduction->name }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            Nominal Potongan
                        </p>

                        <p class="mt-2 text-2xl font-bold text-red-600">
                            Rp {{ number_format($deduction->amount, 0, ',', '.') }}
                        </p>

                    </div>

                </div>

                <div>

                    <p class="text-sm text-gray-500 mb-2">
                        Deskripsi
                    </p>

                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-gray-700">

                        {{ $deduction->description ?: 'Tidak ada deskripsi.' }}

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t">

                    <div>

                        <p class="text-sm text-gray-500">
                            Dibuat Pada
                        </p>

                        <p class="mt-2 font-medium text-gray-800">
                            {{ $deduction->created_at ? $deduction->created_at->translatedFormat('d F Y H:i') : '-' }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            Terakhir Diubah
                        </p>

                        <p class="mt-2 font-medium text-gray-800">
                            {{ $deduction->updated_at ? $deduction->updated_at->translatedFormat('d F Y H:i') : '-' }}
                        </p>

                    </div>

                </div>

            </div>

            <div class="flex justify-end gap-3 px-6 py-5 border-t">

                <a href="{{ route('deductions.index') }}"
                    class="px-6 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition">

                    Kembali

                </a>

                <a href="{{ route('deductions.edit', $deduction) }}"
                    class="px-6 py-3 rounded-xl bg-yellow-500 text-white hover:bg-yellow-600 transition">

                    Edit Data

                </a>

            </div>

        </div>

    </div>

@endsection