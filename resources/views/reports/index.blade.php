@extends('layouts.app')

@section('title', 'Laporan Penggajian')

@section('page-title', 'Laporan Penggajian')

@section('page-description')
    Laporan seluruh transaksi penggajian karyawan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
            Dashboard
        </a>

        <span>/</span>

        <span class="font-semibold text-blue-600">
            Laporan Penggajian
        </span>

    </nav>

@endsection

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5">

                <div>

                    <h2 class="text-2xl font-bold text-gray-800">

                        Laporan Penggajian

                    </h2>

                    <p class="text-gray-500 mt-1">

                        Menampilkan seluruh transaksi penggajian karyawan.

                    </p>

                </div>

                <a href="{{ route('reports.print', request()->query()) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-medium transition">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />

                    </svg>

                    Cetak PDF

                </a>

            </div>

        </div>


        {{-- Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Total Data --}}
            <div class="bg-white rounded-2xl shadow-sm border p-6">

                <p class="text-gray-500 text-sm">

                    Total Penggajian

                </p>

                <h2 class="text-3xl font-bold text-blue-600 mt-2">

                    {{ $reports->total() }}

                </h2>

                <p class="text-xs text-gray-400 mt-2">

                    Total transaksi payroll

                </p>

            </div>

            {{-- Total Gaji --}}
            <div class="bg-white rounded-2xl shadow-sm border p-6">

                <p class="text-gray-500 text-sm">

                    Total Gaji Dibayarkan

                </p>

                <h2 class="text-2xl font-bold text-green-600 mt-2">

                    Rp {{ number_format($reports->sum('total_salary'), 0, ',', '.') }}

                </h2>

                <p class="text-xs text-gray-400 mt-2">

                    Seluruh pembayaran gaji

                </p>

            </div>

            {{-- Karyawan --}}
            <div class="bg-white rounded-2xl shadow-sm border p-6">

                <p class="text-gray-500 text-sm">

                    Total Karyawan Digaji

                </p>

                <h2 class="text-3xl font-bold text-indigo-600 mt-2">

                    {{ $reports->unique('employee_id')->count() }}

                </h2>

                <p class="text-xs text-gray-400 mt-2">

                    Karyawan yang menerima gaji

                </p>

            </div>

        </div>


        {{-- Filter --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <form method="GET">

                <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

                    {{-- Search --}}
                    <div>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari Nama / NIK..." class="w-full rounded-xl border-gray-300">

                    </div>

                    {{-- Employee --}}
                    <div>

                        <select name="employee" class="w-full rounded-xl border-gray-300">

                            <option value="">
                                Semua Karyawan
                            </option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ request('employee') == $employee->id ? 'selected' : '' }}>

                                    {{ $employee->full_name }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- Bulan --}}
                    <div>

                        <select name="month" class="w-full rounded-xl border-gray-300">

                            <option value="">
                                Semua Bulan
                            </option>

                            @foreach (range(1, 12) as $m)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>

                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- Tahun --}}
                    <div>

                        <select name="year" class="w-full rounded-xl border-gray-300">

                            <option value="">
                                Semua Tahun
                            </option>

                            @for ($y = date('Y'); $y >= 2023; $y--)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>

                                    {{ $y }}

                                </option>
                            @endfor

                        </select>

                    </div>

                    {{-- Tombol --}}
                    <div class="flex gap-2">

                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-xl">

                            Filter

                        </button>

                        <a href="{{ route('reports.index') }}"
                            class="flex-1 text-center py-3 rounded-xl border hover:bg-gray-100">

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

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                No
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Periode
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Karyawan
                            </th>

                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Jabatan
                            </th>

                            <th class="px-6 py-4 text-right text-sm font-semibold">
                                Total Gaji
                            </th>

                            <th class="px-6 py-4 text-center text-sm font-semibold">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($reports as $report)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $loop->iteration + ($reports->firstItem() - 1) }}

                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">

                                        {{ \Carbon\Carbon::parse($report->payroll_period)->translatedFormat('F Y') }}

                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <div class="font-semibold">

                                        {{ $report->employee->full_name }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        {{ $report->employee->employee_number }}

                                    </div>

                                </td>

                                <td class="px-6 py-4">

                                    {{ $report->employee->position->name }}

                                </td>

                                <td class="px-6 py-4 text-right font-semibold text-green-600">

                                    Rp {{ number_format($report->total_salary, 0, ',', '.') }}

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('reports.show', $report) }}"
                                            class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200">

                                            Detail

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-16">

                                    <div class="text-6xl">

                                        📊

                                    </div>

                                    <h3 class="text-lg font-semibold mt-4">

                                        Belum ada laporan penggajian

                                    </h3>

                                    <p class="text-gray-500 mt-2">

                                        Data akan muncul setelah transaksi penggajian dibuat.

                                    </p>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($reports->hasPages())
                <div class="border-t px-6 py-4">

                    {{ $reports->links() }}

                </div>
            @endif

        </div>
    </div>

@endsection
