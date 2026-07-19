@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('page-description')
    Selamat datang di Sistem Informasi Penggajian Karyawan.
@endsection

@section('content')

<div class="space-y-6">

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <p class="text-gray-500 text-sm">Total Karyawan</p>
            <h2 class="mt-2 text-3xl font-bold text-blue-600">
                {{ $totalEmployees }}
            </h2>
        </div>

        @if($user->role == 'Administrator')

        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <p class="text-gray-500 text-sm">Total Jabatan</p>
            <h2 class="mt-2 text-3xl font-bold text-green-600">
                {{ $totalPositions }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <p class="text-gray-500 text-sm">Total Potongan</p>
            <h2 class="mt-2 text-3xl font-bold text-red-600">
                {{ $totalDeductions }}
            </h2>
        </div>

        @endif

        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <p class="text-gray-500 text-sm">Total Penggajian</p>
            <h2 class="mt-2 text-3xl font-bold text-yellow-600">
                {{ $totalPayrolls }}
            </h2>
        </div>

    </div>

    {{-- Total Gaji --}}
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-lg p-6 text-white">

        <p class="text-blue-100">
            Total Penggajian Keseluruhan
        </p>

        <h2 class="mt-2 text-4xl font-bold">
            Rp {{ number_format($totalSalary,0,',','.') }}
        </h2>

    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Informasi User --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <h3 class="text-lg font-semibold mb-4">
                Informasi Login
            </h3>

            <table class="w-full text-sm">

                <tr>
                    <td class="py-2 text-gray-500">Nama</td>
                    <td class="font-medium">{{ $user->name }}</td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">Email</td>
                    <td>{{ $user->email }}</td>
                </tr>

                <tr>
                    <td class="py-2 text-gray-500">Role</td>
                    <td>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs">
                            {{ $user->role }}
                        </span>
                    </td>
                </tr>

            </table>

        </div>

        {{-- Hari Ini --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <h3 class="text-lg font-semibold mb-4">
                Hari Ini
            </h3>

            <div class="text-center">

                <h1 class="text-5xl font-bold text-blue-600">

                    {{ now()->format('d') }}

                </h1>

                <p class="mt-2">

                    {{ now()->translatedFormat('F Y') }}

                </p>

                <p class="text-gray-500">

                    {{ now()->translatedFormat('l') }}

                </p>

            </div>

        </div>

        {{-- Payroll Terbaru --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <h3 class="text-lg font-semibold mb-4">

                Payroll Terbaru

            </h3>

            <div class="space-y-4">

                @forelse($latestPayrolls as $payroll)

                    <div class="border-b pb-3">

                        <p class="font-medium">

                            {{ $payroll->employee->full_name }}

                        </p>

                        <p class="text-sm text-gray-500">

                            {{ \Carbon\Carbon::parse($payroll->payroll_period)->translatedFormat('F Y') }}

                        </p>

                        <p class="text-blue-600 font-semibold">

                            Rp {{ number_format($payroll->total_salary,0,',','.') }}

                        </p>

                    </div>

                @empty

                    <p class="text-gray-500">

                        Belum ada data payroll.

                    </p>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Hanya Administrator --}}
    @if($user->role == 'Administrator')

    <div class="bg-white rounded-2xl shadow-sm border">

        <div class="p-6 border-b">

            <h3 class="text-xl font-semibold">

                Karyawan Terbaru

            </h3>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left p-4">NIK</th>

                        <th class="text-left">Nama</th>

                        <th class="text-left">Jabatan</th>

                        <th class="text-left">Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($latestEmployees as $employee)

                        <tr class="border-t">

                            <td class="p-4">

                                {{ $employee->employee_number }}

                            </td>

                            <td>

                                {{ $employee->full_name }}

                            </td>

                            <td>

                                {{ $employee->position->name }}

                            </td>

                            <td>

                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">

                                    {{ $employee->employment_status }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-8 text-gray-500">

                                Belum ada data karyawan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @endif

</div>

@endsection