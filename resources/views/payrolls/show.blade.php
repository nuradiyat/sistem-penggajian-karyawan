@extends('layouts.app')

@section('title', 'Detail Penggajian')

@section('page-title', 'Detail Penggajian')

@section('page-description')
    Informasi lengkap data penggajian karyawan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
            Dashboard
        </a>

        <span>/</span>

        <a href="{{ route('payrolls.index') }}" class="hover:text-blue-600">
            Data Penggajian
        </a>

        <span>/</span>

        <span class="font-semibold text-blue-600">
            Detail Penggajian
        </span>

    </nav>

@endsection

@section('content')

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- ==========================
        INFORMASI KARYAWAN
    =========================== --}}
        <div class="xl:col-span-2">

            <div class="bg-white rounded-2xl shadow-md border">

                <div class="px-6 py-5 border-b">

                    <h2 class="text-xl font-semibold text-gray-800">
                        Informasi Karyawan
                    </h2>

                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="text-sm text-gray-500">
                                Nomor Karyawan
                            </label>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $payroll->employee->employee_number }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">
                                Nama Karyawan
                            </label>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $payroll->employee->full_name }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">
                                Jabatan
                            </label>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $payroll->employee->position->name }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">
                                Periode Penggajian
                            </label>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ \Carbon\Carbon::parse($payroll->payroll_period)->translatedFormat('F Y') }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- ==========================
            RINCIAN GAJI
        =========================== --}}

            <div class="bg-white rounded-2xl shadow-md border mt-6">

                <div class="px-6 py-5 border-b">

                    <h2 class="text-xl font-semibold text-gray-800">

                        Rincian Penggajian

                    </h2>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <tbody class="divide-y divide-gray-200">

                            <tr>

                                <td class="px-6 py-4 font-medium">
                                    Gaji Pokok
                                </td>

                                <td class="px-6 py-4 text-right">
                                    Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}
                                </td>

                            </tr>

                            <tr>

                                <td class="px-6 py-4 font-medium">
                                    Tunjangan
                                </td>

                                <td class="px-6 py-4 text-right">
                                    Rp {{ number_format($payroll->allowance, 0, ',', '.') }}
                                </td>

                            </tr>

                            <tr>

                                <td class="px-6 py-4 font-medium">
                                    Bonus
                                </td>

                                <td class="px-6 py-4 text-right">
                                    Rp {{ number_format($payroll->bonus, 0, ',', '.') }}
                                </td>

                            </tr>

                            <tr>

                                <td class="px-6 py-4 font-medium">
                                    Lembur
                                </td>

                                <td class="px-6 py-4 text-right">
                                    Rp {{ number_format($payroll->overtime, 0, ',', '.') }}
                                </td>

                            </tr>

                            <tr>

                                <td class="px-6 py-4 font-medium text-red-600">
                                    Total Potongan
                                </td>

                                <td class="px-6 py-4 text-right text-red-600">
                                    Rp {{ number_format($payroll->total_deduction, 0, ',', '.') }}
                                </td>

                            </tr>

                            <tr class="bg-green-50">

                                <td class="px-6 py-5 text-lg font-bold">

                                    Total Gaji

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

        {{-- ==========================
SIDEBAR
=========================== --}}
        <div class="space-y-6">

            {{-- Potongan --}}
            <div class="bg-white rounded-2xl shadow-md border">

                <div class="px-6 py-5 border-b">

                    <h2 class="text-lg font-semibold text-gray-800">

                        Daftar Potongan

                    </h2>

                </div>

                <div class="p-6">

                    @forelse($payroll->payrollDeductions as $item)
                        <div class="flex justify-between items-center py-3 border-b last:border-none">

                            <span class="text-gray-700">

                                {{ $item->deduction->name }}

                            </span>

                            <span class="font-semibold text-red-600">

                                Rp {{ number_format($item->amount, 0, ',', '.') }}

                            </span>

                        </div>

                    @empty

                        <div class="text-center py-6">

                            <div class="text-4xl mb-2">
                                📄
                            </div>

                            <p class="text-gray-500">

                                Tidak ada potongan.

                            </p>

                        </div>
                    @endforelse

                </div>

            </div>

            {{-- Catatan --}}
            <div class="bg-white rounded-2xl shadow-md border">

                <div class="px-6 py-5 border-b">

                    <h2 class="text-lg font-semibold text-gray-800">

                        Catatan

                    </h2>

                </div>

                <div class="p-6">

                    @if ($payroll->notes)
                        <p class="text-gray-700 leading-relaxed">

                            {{ $payroll->notes }}

                        </p>
                    @else
                        <p class="italic text-gray-400">

                            Tidak ada catatan.

                        </p>
                    @endif

                </div>

            </div>

            {{-- Informasi --}}
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">

                <h3 class="font-semibold text-blue-700 mb-4">

                    Informasi Data

                </h3>

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between">

                        <span class="text-gray-600">

                            Dibuat

                        </span>

                        <span class="font-medium">

                            {{ $payroll->created_at->format('d M Y H:i') }}

                        </span>

                    </div>

                    <div class="flex justify-between">

                        <span class="text-gray-600">

                            Terakhir Diubah

                        </span>

                        <span class="font-medium">

                            {{ $payroll->updated_at->format('d M Y H:i') }}

                        </span>

                    </div>

                </div>

            </div>

            {{-- Tombol --}}
            <div class="grid grid-cols-2 gap-3">

                <a href="{{ route('payrolls.index') }}"
                    class="text-center py-3 rounded-xl border border-gray-300 hover:bg-gray-100 transition">

                    ← Kembali

                </a>

                <a href="{{ route('payrolls.pdf', $payroll) }}" target="_blank"
                    class="text-center py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white transition">

                    📄 Cetak PDF

                </a>

                <form action="{{ route('payrolls.destroy', $payroll) }}" method="POST" class="col-span-2"
                    onsubmit="return confirm('Yakin ingin menghapus data penggajian ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white transition">

                        🗑️ Hapus Data

                    </button>

                </form>

            </div>

        </div>

    @endsection
