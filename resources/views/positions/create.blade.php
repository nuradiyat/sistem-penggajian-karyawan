@extends('layouts.app')

@section('title', 'Tambah Jabatan')

@section('page-title', 'Tambah Jabatan')

@section('page-description')
    Menambahkan data jabatan baru.
@endsection

@section('breadcrumb')
<nav class="flex items-center gap-2 text-sm text-gray-500">
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span>/</span>
    <a href="{{ route('positions.index') }}" class="hover:text-blue-600">Data Jabatan</a>
    <span>/</span>
    <span class="text-blue-600 font-semibold">Tambah Jabatan</span>
</nav>
@endsection

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-200">

    <div class="px-6 py-5 border-b">
        <h2 class="text-xl font-semibold text-gray-800">
            Form Tambah Jabatan
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Lengkapi informasi jabatan di bawah ini.
        </p>
    </div>

    <form action="{{ route('positions.store') }}" method="POST" class="p-6">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Nama Jabatan --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Nama Jabatan
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh : Staff Administrasi"
                    class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                @error('name')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Gaji Pokok --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Gaji Pokok
                </label>

                <input
                    type="number"
                    name="basic_salary"
                    value="{{ old('basic_salary') }}"
                    placeholder="0"
                    min="0"
                    class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                @error('basic_salary')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tunjangan --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Tunjangan
                </label>

                <input
                    type="number"
                    name="allowance"
                    value="{{ old('allowance') }}"
                    placeholder="0"
                    min="0"
                    class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                @error('allowance')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">
                    Deskripsi
                </label>

                <input
                    type="text"
                    name="description"
                    value="{{ old('description') }}"
                    placeholder="Masukkan deskripsi jabatan"
                    class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                @error('description')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t">

            <a href="{{ route('positions.index') }}"
                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                Kembali
            </a>

            <button
                type="reset"
                class="px-5 py-2.5 rounded-xl bg-gray-500 text-white hover:bg-gray-600 transition">
                Reset
            </button>

            <button
                type="submit"
                class="px-5 py-2.5 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                Simpan Data
            </button>

        </div>

    </form>

</div>

@endsection