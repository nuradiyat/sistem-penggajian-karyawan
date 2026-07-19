@extends('layouts.app')

@section('title', 'Detail Jabatan')

@section('page-title', 'Detail Jabatan')

@section('page-description')
    Informasi lengkap data jabatan.
@endsection

@section('breadcrumb')

<nav class="flex items-center gap-2 text-sm text-gray-500">

    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
        Dashboard
    </a>

    <span>/</span>

    <a href="{{ route('positions.index') }}" class="hover:text-blue-600">
        Data Jabatan
    </a>

    <span>/</span>

    <span class="text-blue-600 font-medium">
        Detail Jabatan
    </span>

</nav>

@endsection

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-200">

    {{-- Header --}}
    <div class="px-6 py-5 border-b">

        <h2 class="text-xl font-semibold text-gray-800">
            Detail Jabatan
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Informasi lengkap mengenai jabatan.
        </p>

    </div>

    {{-- Content --}}
    <div class="p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Nama Jabatan --}}
            <div>

                <label class="block text-sm font-medium text-gray-500 mb-2">
                    Nama Jabatan
                </label>

                <div class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3">
                    {{ $position->name }}
                </div>

            </div>

            {{-- Gaji Pokok --}}
            <div>

                <label class="block text-sm font-medium text-gray-500 mb-2">
                    Gaji Pokok
                </label>

                <div class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3">
                    Rp {{ number_format($position->basic_salary, 0, ',', '.') }}
                </div>

            </div>

            {{-- Tunjangan --}}
            <div>

                <label class="block text-sm font-medium text-gray-500 mb-2">
                    Tunjangan
                </label>

                <div class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3">
                    Rp {{ number_format($position->allowance, 0, ',', '.') }}
                </div>

            </div>

            {{-- Deskripsi --}}
            <div>

                <label class="block text-sm font-medium text-gray-500 mb-2">
                    Deskripsi
                </label>

                <div class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 min-h-[48px]">
                    {{ $position->description ?: '-' }}
                </div>

            </div>

            {{-- Dibuat --}}
            <div>

                <label class="block text-sm font-medium text-gray-500 mb-2">
                    Dibuat Pada
                </label>

                <div class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3">
                    {{ $position->created_at->translatedFormat('d F Y H:i') }}
                </div>

            </div>

            {{-- Diupdate --}}
            <div>

                <label class="block text-sm font-medium text-gray-500 mb-2">
                    Terakhir Diubah
                </label>

                <div class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3">
                    {{ $position->updated_at->translatedFormat('d F Y H:i') }}
                </div>

            </div>

        </div>

    </div>

    {{-- Footer --}}
    <div class="flex justify-end gap-3 px-6 py-5 border-t">

        <a href="{{ route('positions.index') }}"
            class="px-5 py-2.5 rounded-xl border border-gray-300 hover:bg-gray-100 transition">

            Kembali

        </a>

        <a href="{{ route('positions.edit', $position) }}"
            class="px-5 py-2.5 rounded-xl bg-yellow-500 text-white hover:bg-yellow-600 transition">

            Edit Data

        </a>

    </div>

</div>

@endsection