@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('page-title', 'Detail Karyawan')

@section('page-description')
    Menampilkan informasi lengkap data karyawan.
@endsection

@section('breadcrumb')

    <nav class="flex items-center space-x-2 text-sm text-gray-500">

        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
            Dashboard
        </a>

        <span>/</span>

        <a href="{{ route('employees.index') }}" class="hover:text-blue-600">
            Data Karyawan
        </a>

        <span>/</span>

        <span class="font-medium text-blue-600">
            Detail Karyawan
        </span>

    </nav>

@endsection

@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

            <div class="p-8 text-center">

                <div class="w-28 h-28 mx-auto rounded-full bg-blue-100 flex items-center justify-center">

                    <span class="text-4xl font-bold text-blue-600">

                        {{ strtoupper(substr($employee->full_name, 0, 1)) }}

                    </span>

                </div>

                <h2 class="mt-5 text-2xl font-bold text-gray-800">

                    {{ $employee->full_name }}

                </h2>

                <p class="text-gray-500 mt-1">

                    {{ $employee->position->name }}

                </p>

                <span class="inline-block mt-4 px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm">

                    {{ $employee->employment_status }}

                </span>

            </div>

        </div>

        {{-- Detail --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100">

            <div class="px-6 py-4 border-b">

                <h2 class="text-xl font-semibold">

                    Informasi Karyawan

                </h2>

            </div>

            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="text-sm text-gray-500">

                            Nomor Karyawan

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->employee_number }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Nama Lengkap

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->full_name }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Jenis Kelamin

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Jabatan

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->position->name }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Email

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->email }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Nomor Telepon

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->phone }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Status Karyawan

                        </label>

                        <p class="font-semibold mt-1">

                            {{ $employee->employment_status }}

                        </p>

                    </div>

                    <div>

                        <label class="text-sm text-gray-500">

                            Tanggal Masuk

                        </label>

                        <p class="font-semibold mt-1">

                            {{ \Carbon\Carbon::parse($employee->join_date)->translatedFormat('d F Y') }}

                        </p>

                    </div>

                </div>

                <div class="mt-6">

                    <label class="text-sm text-gray-500">

                        Alamat

                    </label>

                    <div class="mt-2 p-4 rounded-xl bg-gray-50 border">

                        {{ $employee->address }}

                    </div>

                </div>

            </div>

            <div class="flex justify-end gap-3 px-6 py-4 border-t">

                <a href="{{ route('employees.index') }}" class="px-6 py-3 border rounded-xl hover:bg-gray-100">

                    Kembali

                </a>

                <a href="{{ route('employees.edit', $employee) }}"
                    class="px-6 py-3 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600">

                    Edit Data

                </a>

            </div>

        </div>

    </div>

@endsection