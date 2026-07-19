@extends('layouts.app')

@section('title', 'Data Potongan')

@section('page-title', 'Data Potongan')

@section('page-description')
    Kelola seluruh data potongan gaji karyawan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">

            Dashboard

        </a>

        <span>/</span>

        <span class="font-medium text-blue-600">

            Data Potongan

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

                        Data Potongan

                    </h2>

                    <p class="text-gray-500 mt-1">

                        Daftar seluruh jenis potongan gaji.

                    </p>

                </div>

                <a href="{{ route('deductions.create') }}"
                    class="inline-flex items-center justify-center px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">

                    + Tambah Potongan

                </a>

            </div>

        </div>

        {{-- Search --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <form method="GET">

                <div class="flex flex-col md:flex-row gap-4">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama potongan..."
                        class="flex-1 rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">

                    <button class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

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

                                Nama Potongan

                            </th>

                            <th class="px-6 py-4 text-right">

                                Nominal

                            </th>

                            <th class="px-6 py-4 text-left">

                                Deskripsi

                            </th>

                            <th class="px-6 py-4 text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($deductions as $deduction)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $loop->iteration + ($deductions->firstItem() - 1) }}

                                </td>

                                <td class="px-6 py-4 font-medium">

                                    {{ $deduction->name }}

                                </td>

                                <td class="px-6 py-4 text-right text-red-600 font-semibold">

                                    Rp {{ number_format($deduction->amount, 0, ',', '.') }}

                                </td>

                                <td class="px-6 py-4">

                                    {{ Str::limit($deduction->description, 40) }}

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('deductions.show', $deduction) }}"
                                            class="px-3 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">

                                            Detail

                                        </a>

                                        <a href="{{ route('deductions.edit', $deduction) }}"
                                            class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">

                                            Edit

                                        </a>

                                        <form action="{{ route('deductions.destroy', $deduction) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="py-10 text-center text-gray-500">

                                    Data potongan belum tersedia.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="p-6 border-t">

                {{ $deductions->withQueryString()->links() }}

            </div>

        </div>

    </div>

@endsection