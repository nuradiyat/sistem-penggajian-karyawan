@extends('layouts.app')

@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Data Karyawan')
@section('page-description', 'Perbarui informasi data karyawan.')

@section('breadcrumb')
    <div class="flex items-center text-sm text-gray-500 space-x-2">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <span>/</span>
        <a href="{{ route('employees.index') }}" class="hover:text-blue-600">Karyawan</a>
        <span>/</span>
        <span class="text-blue-600 font-medium">Edit</span>
    </div>
@endsection

@section('content')

    <div class="max-w-5xl mx-auto">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

            <div class="px-6 py-5 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">
                    Form Edit Karyawan
                </h2>
            </div>

            <form action="{{ route('employees.update', $employee) }}" method="POST" class="p-6">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- NIK --}}
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            NIK
                        </label>

                        <input type="text" name="employee_number"
                            value="{{ old('employee_number', $employee->employee_number) }}"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        @error('employee_number')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Nama Lengkap
                        </label>

                        <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name) }}"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        @error('full_name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jabatan --}}
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Jabatan
                        </label>

                        <select name="position_id"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position_id', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                    {{ $position->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('position_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Jenis Kelamin
                        </label>

                        <select name="gender"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            <option value="L" {{ old('gender', $employee->gender) == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>

                            <option value="P" {{ old('gender', $employee->gender) == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>

                        </select>

                        @error('gender')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- No HP --}}
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Nomor HP
                        </label>

                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        @error('phone')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Email --}}
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email', $employee->email) }}"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select name="employment_status"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            <option value="Tetap"
                                {{ old('employment_status', $employee->employment_status) == 'Tetap' ? 'selected' : '' }}>
                                Tetap
                            </option>

                            <option value="Kontrak"
                                {{ old('employment_status', $employee->employment_status) == 'Kontrak' ? 'selected' : '' }}>
                                Kontrak
                            </option>

                            <option value="Magang"
                                {{ old('employment_status', $employee->employment_status) == 'Magang' ? 'selected' : '' }}>
                                Magang
                            </option>

                        </select>

                        @error('employment_status')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Tanggal Masuk --}}
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Tanggal Masuk
                        </label>

                        <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date) }}"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        @error('join_date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Alamat --}}
                    <div class="md:col-span-2">

                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Alamat
                        </label>

                        <textarea name="address" rows="4"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('address', $employee->address) }}</textarea>

                        @error('address')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('employees.index') }}"
                        class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                        Batal
                    </a>

                    <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                        Update Data
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection