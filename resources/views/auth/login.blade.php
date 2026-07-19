@extends('layouts.guest')

@section('title', 'Login')

@section('content')

    <div class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            {{-- Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-10 text-center">

                <div class="mx-auto flex items-center justify-center w-20 h-20 rounded-full bg-white shadow-lg">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-6h13v6M9 5v6h13V5M3 5h4v14H3V5z" />

                    </svg>

                </div>

                <h1 class="mt-6 text-2xl font-bold text-white">
                    Sistem Informasi Penggajian
                </h1>

                <p class="mt-2 text-sm text-blue-100">
                    Employee Payroll Management System
                </p>

            </div>

            {{-- Form --}}
            <div class="p-8">

                <form action="{{ route('login.process') }}" method="POST" class="space-y-6">

                    @csrf

                    {{-- Email --}}
                    <div>

                        <label class="block mb-2 text-sm font-semibold text-gray-700">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @else border-gray-300 @enderror"
                            placeholder="Masukkan email">

                        @error('email')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Password --}}
                    <div>

                        <label class="block mb-2 text-sm font-semibold text-gray-700">
                            Password
                        </label>

                        <input type="password" name="password" required
                            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @else border-gray-300 @enderror"
                            placeholder="Masukkan password">

                        @error('password')
                            <p class="mt-2 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Remember --}}
                    <div class="flex items-center justify-between">

                        <label class="flex items-center text-sm text-gray-600">

                            <input type="checkbox" name="remember"
                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                            <span class="ml-2">
                                Remember Me
                            </span>

                        </label>

                    </div>

                    {{-- Button --}}
                    <button type="submit"
                        class="w-full py-3 font-semibold text-white transition bg-blue-600 rounded-xl hover:bg-blue-700">

                        Login

                    </button>

                </form>

            </div>

        </div>

        {{-- Footer --}}
        <div class="mt-6 text-center text-sm text-gray-500">

            © {{ date('Y') }}

            Sistem Informasi Penggajian Karyawan

            <br>

            Version 1.0.0

        </div>

    </div>

@endsection