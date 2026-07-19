@extends('layouts.app')

@section('title', 'Data Penggajian')

@section('page-title', 'Data Penggajian')

@section('page-description')
    Kelola seluruh data penggajian karyawan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
            Dashboard
        </a>

        <span>/</span>

        <span class="font-medium text-blue-600">
            Data Penggajian
        </span>

    </nav>

@endsection

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>

                    <h2 class="text-xl font-semibold text-gray-800">

                        Daftar Penggajian

                    </h2>

                    <p class="text-gray-500 mt-1">

                        Menampilkan seluruh data penggajian karyawan.

                    </p>

                </div>

                <a href="{{ route('payrolls.create') }}"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl transition">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                    </svg>

                    Tambah Penggajian

                </a>

            </div>

        </div>

        {{-- Filter --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <form method="GET">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    {{-- Search --}}
                    <div>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari Nama / NIK..."
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    </div>

                    {{-- Bulan --}}
                    <div>

                        <select name="month"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-700 focus:ring-2 focus:ring-blue-500">

                            <option value="">Semua Bulan</option>

                            @foreach (range(1, 12) as $m)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>

                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- Tahun --}}
                    <div>

                        <select name="year"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-700 focus:ring-2 focus:ring-blue-500">

                            <option value="">Semua Tahun</option>

                            @for ($y = date('Y'); $y >= 2023; $y--)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>

                                    {{ $y }}

                                </option>
                            @endfor

                        </select>

                    </div>

                    {{-- Button --}}
                    <div class="flex gap-2">

                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-xl">

                            Filter

                        </button>

                        <a href="{{ route('payrolls.index') }}"
                            class="flex-1 text-center py-3 rounded-xl border border-gray-300 hover:bg-gray-100">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                No
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                Periode
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                Karyawan
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                                Jabatan
                            </th>

                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">
                                Total Gaji
                            </th>

                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($payrolls as $payroll)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $loop->iteration + ($payrolls->firstItem() - 1) }}

                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">

                                        {{ \Carbon\Carbon::parse($payroll->payroll_period)->translatedFormat('F Y') }}

                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <div class="font-semibold">

                                        {{ $payroll->employee->full_name }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        {{ $payroll->employee->employee_number }}

                                    </div>

                                </td>

                                <td class="px-6 py-4">

                                    {{ $payroll->employee->position->name }}

                                </td>

                                <td class="px-6 py-4 text-right font-semibold text-green-600">

                                    Rp {{ number_format($payroll->total_salary, 0, ',', '.') }}

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex flex-wrap justify-center gap-2">

                                        {{-- Detail --}}
                                        <a href="{{ route('payrolls.show', $payroll) }}"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12H9m12 0A9 9 0 1112 3a9 9 0 019 9z" />

                                            </svg>

                                            Detail

                                        </a>

                                        {{-- Cetak PDF --}}
                                        <a href="{{ route('payrolls.pdf', $payroll) }}" target="_blank"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 transition">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v12m0 0l-4-4m4 4l4-4M5 20h14" />

                                            </svg>

                                            PDF

                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('payrolls.destroy', $payroll) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data penggajian ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7L5 7M10 11v6m4-6v6M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0h8l-1 12H9L8 7z" />

                                                </svg>

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-12">

                                    <div class="text-6xl mb-3">

                                        💰

                                    </div>

                                    <h3 class="font-semibold text-lg">

                                        Belum ada data penggajian

                                    </h3>

                                    <p class="text-gray-500 mt-2">

                                        Silakan tambahkan data penggajian terlebih dahulu.

                                    </p>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($payrolls->hasPages())
                <div class="px-6 py-4 border-t">

                    {{ $payrolls->links() }}

                </div>
            @endif

        </div>

    </div>

@endsection
