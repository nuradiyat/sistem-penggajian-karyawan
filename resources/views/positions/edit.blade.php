@extends('layouts.app')

@section('title', 'Edit Jabatan')

@section('page-title', 'Edit Jabatan')

@section('page-description')
    Memperbarui data jabatan perusahaan.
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

        <span class="font-semibold text-blue-600">
            Edit Jabatan
        </span>

    </nav>

@endsection

@section('content')

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

        {{-- Header --}}
        <div class="px-6 py-5 border-b">

            <h2 class="text-xl font-bold text-gray-800">
                Form Edit Jabatan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi jabatan di bawah ini.
            </p>

        </div>

        {{-- Form --}}
        <form action="{{ route('positions.update', $position) }}" method="POST" class="p-6">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Nama Jabatan --}}
                <div>

                    <label class="block mb-2 text-sm font-semibold text-gray-700">
                        Nama Jabatan <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="name" value="{{ old('name', $position->name) }}"
                        placeholder="Masukkan nama jabatan"
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('name')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Gaji Pokok --}}
                <div>

                    <label class="block mb-2 text-sm font-semibold text-gray-700">
                        Gaji Pokok <span class="text-red-500">*</span>
                    </label>

                    <input type="number" name="basic_salary" value="{{ old('basic_salary', $position->basic_salary) }}"
                        min="0" placeholder="0"
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('basic_salary')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Tunjangan --}}
                <div>

                    <label class="block mb-2 text-sm font-semibold text-gray-700">
                        Tunjangan
                    </label>

                    <input type="number" name="allowance" value="{{ old('allowance', $position->allowance) }}"
                        min="0" placeholder="0"
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @error('allowance')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Deskripsi --}}
                <div>

                    <label class="block mb-2 text-sm font-semibold text-gray-700">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="4" placeholder="Masukkan deskripsi jabatan..."
                        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $position->description) }}</textarea>

                    @error('description')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-8 pt-6 border-t">

                <a href="{{ route('positions.index') }}"
                    class="px-6 py-3 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 transition">

                    Batal

                </a>

                <button type="submit" class="px-6 py-3 rounded-xl bg-yellow-500 text-white hover:bg-yellow-600 transition">

                    Update Data

                </button>

            </div>

        </form>

    </div>

@endsection