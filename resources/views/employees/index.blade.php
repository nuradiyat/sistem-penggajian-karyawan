@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('page-title', 'Data Karyawan')

@section('page-description')
    Kelola seluruh data karyawan perusahaan.
@endsection

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                {{-- Search --}}
                <form action="{{ route('employees.index') }}" method="GET" class="flex gap-3">

                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari NIK, Nama, Email..."
                        class="w-80 rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">

                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">

                        Cari

                    </button>

                </form>

                {{-- Button --}}
                <a href="{{ route('employees.create') }}"
                    class="inline-flex items-center justify-center px-5 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition">

                    + Tambah Karyawan

                </a>

            </div>

        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr class="text-sm text-gray-700">

                            <th class="px-6 py-4 text-left">
                                No
                            </th>

                            <th class="px-6 py-4 text-left">
                                NIK
                            </th>

                            <th class="px-6 py-4 text-left">
                                Nama
                            </th>

                            <th class="px-6 py-4 text-left">
                                Jabatan
                            </th>

                            <th class="px-6 py-4 text-center">
                                Status
                            </th>

                            <th class="px-6 py-4 text-center">
                                Bergabung
                            </th>

                            <th class="px-6 py-4 text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($employees as $employee)
                            <tr class="border-t hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    {{ $employees->firstItem() + $loop->index }}

                                </td>

                                <td class="px-6 py-4 font-medium">

                                    {{ $employee->employee_number }}

                                </td>

                                <td class="px-6 py-4">

                                    <div>

                                        <div class="font-semibold text-gray-800">

                                            {{ $employee->full_name }}

                                        </div>

                                        <div class="text-sm text-gray-500">

                                            {{ $employee->email }}

                                        </div>

                                    </div>

                                </td>

                                <td class="px-6 py-4">

                                    {{ $employee->position->name }}

                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if ($employee->employment_status == 'Tetap')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">

                                            Tetap

                                        </span>
                                    @elseif($employee->employment_status == 'Kontrak')
                                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">

                                            Kontrak

                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs">

                                            Magang

                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4 text-center">

                                    {{ \Carbon\Carbon::parse($employee->join_date)->format('d M Y') }}

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('employees.show', $employee) }}"
                                            class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200">

                                            Detail

                                        </a>

                                        <a href="{{ route('employees.edit', $employee) }}"
                                            class="px-3 py-2 rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200">

                                            Edit

                                        </a>

                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-12 text-gray-500">

                                    Belum ada data karyawan.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if ($employees->hasPages())
                <div class="px-6 py-4 border-t">

                    {{ $employees->links() }}

                </div>
            @endif

        </div>

    </div>

@endsection
