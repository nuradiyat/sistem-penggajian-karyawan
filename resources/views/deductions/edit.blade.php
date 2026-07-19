@extends('layouts.app')

@section('title', 'Edit Potongan')

@section('page-title', 'Edit Potongan')

@section('page-description')
    Memperbarui data potongan gaji.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition">
            Dashboard
        </a>

        <span>/</span>

        <a href="{{ route('deductions.index') }}" class="hover:text-blue-600 transition">
            Data Potongan
        </a>

        <span>/</span>

        <span class="font-semibold text-blue-600">
            Edit Potongan
        </span>

    </nav>

@endsection

@section('content')

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

        <div class="px-6 py-5 border-b">

            <h2 class="text-xl font-semibold text-gray-800">

                Form Edit Potongan

            </h2>

            <p class="mt-1 text-sm text-gray-500">

                Perbarui informasi potongan gaji di bawah ini.

            </p>

        </div>

        <form action="{{ route('deductions.update', $deduction) }}" method="POST" class="p-6">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Nama Potongan --}}
                <div>

                    <label class="block mb-2 text-sm font-semibold text-gray-700">

                        Nama Potongan
                        <span class="text-red-500">*</span>

                    </label>

                    <input type="text" name="name" value="{{ old('name', $deduction->name) }}"
                        placeholder="Contoh : BPJS Kesehatan"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-700 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">

                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Nominal --}}
                <div>

                    <label class="block mb-2 text-sm font-semibold text-gray-700">

                        Nominal Potongan
                        <span class="text-red-500">*</span>

                    </label>

                    <input type="number" name="amount" value="{{ old('amount', $deduction->amount) }}" min="0"
                        placeholder="0"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-700 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">

                    @error('amount')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- Deskripsi --}}
            <div class="mt-6">

                <label class="block mb-2 text-sm font-semibold text-gray-700">

                    Deskripsi

                </label>

                <textarea name="description" rows="5" placeholder="Masukkan deskripsi potongan..."
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-700 placeholder-gray-400 shadow-sm resize-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">{{ old('description', $deduction->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

            </div>

            {{-- Informasi Data --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 pt-6 border-t">

                <div>

                    <label class="block text-sm font-medium text-gray-500">

                        Dibuat Pada

                    </label>

                    <p class="mt-2 text-gray-800 font-semibold">

                        {{ $deduction->created_at ? $deduction->created_at->translatedFormat('d F Y H:i') : '-' }}

                    </p>

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-500">

                        Terakhir Diubah

                    </label>

                    <p class="mt-2 text-gray-800 font-semibold">

                        {{ $deduction->updated_at ? $deduction->updated_at->translatedFormat('d F Y H:i') : '-' }}

                    </p>

                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-6 mt-6 border-t">

                <a href="{{ route('deductions.index') }}"
                    class="px-6 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition">

                    Batal

                </a>

                <button type="submit"
                    class="px-6 py-3 rounded-xl bg-yellow-500 text-white hover:bg-yellow-600 transition shadow-sm">

                    Update Data

                </button>

            </div>

        </form>

    </div>

@endsection