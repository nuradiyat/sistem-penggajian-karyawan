@extends('layouts.app')

@section('title', 'Data Jabatan')

@section('page-title', 'Data Jabatan')

@section('page-description')
    Kelola seluruh data jabatan perusahaan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition">
            Dashboard
        </a>

        <span>/</span>

        <span class="font-medium text-blue-600">
            Data Jabatan
        </span>

    </nav>

@endsection

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-gray-800">

                        Data Jabatan

                    </h2>

                    <p class="mt-1 text-gray-500">

                        Daftar seluruh jabatan beserta gaji pokok dan tunjangan.

                    </p>

                </div>

                <a href="{{ route('positions.create') }}"
                    class="inline-flex items-center justify-center px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">

                    + Tambah Jabatan

                </a>

            </div>

        </div>

        {{-- Search --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <form method="GET">

                <div class="flex flex-col md:flex-row gap-4">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama jabatan..."
                        class="flex-1 border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

                        Cari

                    </button>

                </div>

            </form>

        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="px-6 py-4 text-left">
                                No
                            </th>

                            <th class="px-6 py-4 text-left">
                                Nama Jabatan
                            </th>

                            <th class="px-6 py-4 text-right">
                                Gaji Pokok
                            </th>

                            <th class="px-6 py-4 text-right">
                                Tunjangan
                            </th>

                            <th class="px-6 py-4 text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($positions as $position)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $loop->iteration + ($positions->firstItem() - 1) }}

                                </td>

                                <td class="px-6 py-4 font-medium">

                                    {{ $position->name }}

                                </td>

                                <td class="px-6 py-4 text-right">

                                    Rp {{ number_format($position->basic_salary, 0, ',', '.') }}

                                </td>

                                <td class="px-6 py-4 text-right">

                                    Rp {{ number_format($position->allowance, 0, ',', '.') }}

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('positions.show', $position) }}"
                                            class="px-3 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">

                                            Detail

                                        </a>

                                        <a href="{{ route('positions.edit', $position) }}"
                                            class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">

                                            Edit

                                        </a>

                                        <form action="{{ route('positions.destroy', $position) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="py-10 text-center text-gray-500">

                                    Data jabatan belum tersedia.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="p-6 border-t">

                {{ $positions->withQueryString()->links() }}

            </div>

        </div>

    </div>

@endsection