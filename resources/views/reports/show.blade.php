@extends('layouts.app')

@section('title', 'Detail Laporan Penggajian')

@section('page-title', 'Detail Laporan Penggajian')

@section('page-description')
    Detail laporan transaksi penggajian karyawan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
            Dashboard
        </a>

        <span>/</span>

        <a href="{{ route('reports.index') }}" class="hover:text-blue-600">
            Laporan Penggajian
        </a>

        <span>/</span>

        <span class="font-semibold text-blue-600">
            Detail Laporan
        </span>

    </nav>

@endsection

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-gray-800">

                        Detail Laporan Penggajian

                    </h2>

                    <p class="text-gray-500 mt-1">

                        Informasi lengkap transaksi penggajian karyawan.

                    </p>

                </div>

                <span class="inline-flex px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold">

                    Sudah Dibayarkan

                </span>

            </div>

        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- Informasi --}}
            <div class="xl:col-span-2 space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border">

                    <div class="border-b px-6 py-4">

                        <h3 class="font-semibold text-lg">

                            Informasi Karyawan

                        </h3>

                    </div>

                    <div class="p-6">

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>
                                <label class="text-sm text-gray-500">Nomor Karyawan</label>
                                <p class="font-semibold mt-1">
                                    {{ $payroll->employee->employee_number }}
                                </p>
                            </div>

                            <div>
                                <label class="text-sm text-gray-500">Nama Karyawan</label>
                                <p class="font-semibold mt-1">
                                    {{ $payroll->employee->full_name }}
                                </p>
                            </div>

                            <div>
                                <label class="text-sm text-gray-500">Jabatan</label>
                                <p class="font-semibold mt-1">
                                    {{ $payroll->employee->position->name }}
                                </p>
                            </div>

                            <div>
                                <label class="text-sm text-gray-500">Periode</label>
                                <p class="font-semibold mt-1">
                                    {{ \Carbon\Carbon::parse($payroll->payroll_period)->translatedFormat('F Y') }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Rincian --}}
                <div class="bg-white rounded-2xl shadow-sm border">

                    <div class="border-b px-6 py-4">

                        <h3 class="font-semibold text-lg">

                            Rincian Penggajian

                        </h3>

                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full">

                            <tbody>

                                <tr class="border-b">
                                    <td class="px-6 py-4">Gaji Pokok</td>
                                    <td class="px-6 py-4 text-right font-semibold">
                                        Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr class="border-b">
                                    <td class="px-6 py-4">Tunjangan</td>
                                    <td class="px-6 py-4 text-right font-semibold">
                                        Rp {{ number_format($payroll->allowance, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr class="border-b">
                                    <td class="px-6 py-4">Bonus</td>
                                    <td class="px-6 py-4 text-right font-semibold">
                                        Rp {{ number_format($payroll->bonus, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr class="border-b">
                                    <td class="px-6 py-4">Lembur</td>
                                    <td class="px-6 py-4 text-right font-semibold">
                                        Rp {{ number_format($payroll->overtime, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr class="border-b">
                                    <td class="px-6 py-4 text-red-600">
                                        Total Potongan
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-red-600">
                                        Rp {{ number_format($payroll->total_deduction, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr class="bg-green-50">

                                    <td class="px-6 py-5 text-xl font-bold">

                                        Total Gaji Bersih

                                    </td>

                                    <td class="px-6 py-5 text-right text-2xl font-bold text-green-600">

                                        Rp {{ number_format($payroll->total_salary, 0, ',', '.') }}

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border">

                    <div class="border-b px-6 py-4">

                        <h3 class="font-semibold">

                            Daftar Potongan

                        </h3>

                    </div>

                    <div class="p-6">

                        @forelse($payroll->payrollDeductions as $item)
                            <div class="flex justify-between py-3 border-b last:border-none">

                                <span>

                                    {{ $item->deduction->name }}

                                </span>

                                <span class="font-semibold text-red-600">

                                    Rp {{ number_format($item->amount, 0, ',', '.') }}

                                </span>

                            </div>

                        @empty

                            <p class="text-center text-gray-500">

                                Tidak ada potongan.

                            </p>
                        @endforelse

                    </div>

                </div>

                <div class="bg-white rounded-2xl shadow-sm border">

                    <div class="border-b px-6 py-4">

                        <h3 class="font-semibold">

                            Catatan

                        </h3>

                    </div>

                    <div class="p-6 text-gray-700">

                        {{ $payroll->notes ?: '-' }}

                    </div>

                </div>

            </div>

        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3">

            <a href="{{ route('reports.index') }}" class="px-5 py-3 rounded-xl border border-gray-300 hover:bg-gray-100">

                Kembali

            </a>

            <a href="{{ route('payrolls.print', $payroll) }}" target="_blank"
                class="px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white">

                Cetak PDF

            </a>

        </div>

    </div>

@endsection
