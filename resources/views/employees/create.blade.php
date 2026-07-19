@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('page-title', 'Tambah Karyawan')

@section('page-description')
    Tambahkan data karyawan baru ke dalam sistem.
@endsection

@section('content')

    <div class="max-w-6xl mx-auto">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

            {{-- Header --}}
            <div class="px-6 py-5 border-b border-gray-200">

                <h2 class="text-xl font-semibold text-gray-800">
                    Form Tambah Karyawan
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Lengkapi seluruh data karyawan dengan benar.
                </p>

            </div>

            {{-- Form --}}
            <form action="{{ route('employees.store') }}" method="POST">

                @csrf

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- NIK --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            NIK Karyawan
                        </label>

                        <input type="text" name="employee_number" value="{{ old('employee_number') }}"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                        @error('employee_number')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Nama --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Nama Lengkap
                        </label>

                        <input type="text" name="full_name" value="{{ old('full_name') }}"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                        @error('full_name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Jabatan --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Jabatan
                        </label>

                        <select name="position_id"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                            <option value="">
                                -- Pilih Jabatan --
                            </option>

                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}" @selected(old('position_id') == $position->id)>

                                    {{ $position->name }}

                                </option>
                            @endforeach

                        </select>

                        @error('position_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Gender --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Jenis Kelamin
                        </label>

                        <select name="gender"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                            <option value="">-- Pilih --</option>

                            <option value="L" @selected(old('gender') == 'L')>
                                Laki-laki
                            </option>

                            <option value="P" @selected(old('gender') == 'P')>
                                Perempuan
                            </option>

                        </select>

                        @error('gender')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Telepon --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Nomor Telepon
                        </label>

                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                        @error('phone')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Email --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Status Karyawan
                        </label>

                        <select name="employment_status"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                            <option value="">-- Pilih Status --</option>

                            <option value="Tetap" @selected(old('employment_status') == 'Tetap')>
                                Tetap
                            </option>

                            <option value="Kontrak" @selected(old('employment_status') == 'Kontrak')>
                                Kontrak
                            </option>

                            <option value="Magang" @selected(old('employment_status') == 'Magang')>
                                Magang
                            </option>

                        </select>

                        @error('employment_status')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Join Date --}}
                    <div>

                        <label class="block mb-2 font-medium text-gray-700">
                            Tanggal Bergabung
                        </label>

                        <input type="date" name="join_date" value="{{ old('join_date') }}"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>

                        @error('join_date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Alamat --}}
                    <div class="md:col-span-2">

                        <label class="block mb-2 font-medium text-gray-700">
                            Alamat
                        </label>

                        <textarea name="address" rows="4"
                            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl shadow-sm text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>{{ old('address') }}</textarea>

                        @error('address')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 px-6 py-5 border-t border-gray-200 bg-gray-50 rounded-b-2xl">

                    <a href="{{ route('employees.index') }}"
                        class="px-5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition">

                        Kembali

                    </a>

                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">

                        Simpan Data

                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection