@extends('layouts.app')

@section('title', 'Tambah Penggajian')

@section('page-title', 'Tambah Penggajian')

@section('page-description')
    Menambahkan data penggajian karyawan.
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
            Tambah Penggajian
        </span>

    </nav>

@endsection

@section('content')

    <form action="{{ route('payrolls.store') }}" method="POST" id="payrollForm">

        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- ============================
            FORM INPUT
    ============================= --}}
            <div class="xl:col-span-2">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

                    <div class="px-6 py-5 border-b">

                        <h2 class="text-xl font-semibold text-gray-800">

                            Form Penggajian

                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            Lengkapi data penggajian karyawan.

                        </p>

                    </div>

                    <div class="p-6 space-y-6">

                        {{-- ============================
                        KARYAWAN
                ============================= --}}
                        <div>

                            <label class="block mb-2 font-medium text-gray-700">

                                Karyawan
                                <span class="text-red-500">*</span>

                            </label>

                            <select name="employee_id" id="employee"
                                class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>

                                <option value="">
                                    -- Pilih Karyawan --
                                </option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" data-basic="{{ $employee->position->basic_salary }}"
                                        data-allowance="{{ $employee->position->allowance }}"
                                        data-position="{{ $employee->position->name }}"
                                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>

                                        {{ $employee->employee_number }}
                                        -
                                        {{ $employee->full_name }}
                                        ({{ $employee->position->name }})
                                    </option>
                                @endforeach

                            </select>

                            @error('employee_id')
                                <small class="text-red-500">

                                    {{ $message }}

                                </small>
                            @enderror

                        </div>

                        {{-- ============================
                        INFORMASI
                ============================= --}}

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                            <div>

                                <label class="block mb-2 text-sm font-medium text-gray-700">

                                    Jabatan

                                </label>

                                <input type="text" id="position_name"
                                    class="w-full rounded-xl bg-gray-100 border-gray-200" readonly>

                            </div>

                            <div>

                                <label class="block mb-2 text-sm font-medium text-gray-700">

                                    Gaji Pokok

                                </label>

                                <input type="text" id="basic_salary_display"
                                    class="w-full rounded-xl bg-gray-100 border-gray-200" readonly>

                            </div>

                            <div>

                                <label class="block mb-2 text-sm font-medium text-gray-700">

                                    Tunjangan

                                </label>

                                <input type="text" id="allowance_display"
                                    class="w-full rounded-xl bg-gray-100 border-gray-200" readonly>

                            </div>

                        </div>

                        {{-- ============================
                        PERIODE
                ============================= --}}

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>

                                <label class="block mb-2 font-medium text-gray-700">

                                    Periode Penggajian

                                    <span class="text-red-500">*</span>

                                </label>

                                <input type="date" name="payroll_period" value="{{ old('payroll_period') }}"
                                    class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                                    required>

                                @error('payroll_period')
                                    <small class="text-red-500">

                                        {{ $message }}

                                    </small>
                                @enderror

                            </div>

                            <div>

                                <label class="block mb-2 font-medium text-gray-700">

                                    Bonus

                                </label>

                                <input type="number" min="0" value="{{ old('bonus', 0) }}" name="bonus"
                                    id="bonus"
                                    class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">

                            </div>

                        </div>

                        {{-- ============================
                        LEMBUR
                ============================= --}}

                        <div>

                            <label class="block mb-2 font-medium text-gray-700">

                                Uang Lembur

                            </label>

                            <input type="number" min="0" value="{{ old('overtime', 0) }}" name="overtime"
                                id="overtime"
                                class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">

                        </div>

                        {{-- ============================
                        CATATAN
                ============================= --}}

                        <div>

                            <label class="block mb-2 font-medium text-gray-700">

                                Catatan

                            </label>

                            <textarea rows="4" name="notes"
                                class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">{{ old('notes') }}</textarea>

                        </div>

                    </div>

                </div>

            </div>
            {{-- part 2 --}}
            {{-- ===========================================
            SIDEBAR
    ============================================ --}}
            <div class="space-y-6">

                {{-- ============================
                DAFTAR POTONGAN
        ============================= --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

                    <div class="px-6 py-5 border-b">

                        <h2 class="text-lg font-semibold text-gray-800">

                            Potongan Gaji

                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            Pilih potongan yang berlaku.

                        </p>

                    </div>

                    <div class="p-6 space-y-3 max-h-80 overflow-y-auto">

                        @forelse ($deductions as $deduction)
                            <label
                                class="flex items-start gap-4 p-4 rounded-xl border hover:border-red-400 hover:bg-red-50 transition cursor-pointer">

                                <input type="checkbox" name="deductions[]" value="{{ $deduction->id }}"
                                    data-amount="{{ $deduction->amount }}"
                                    class="deduction-checkbox mt-1 rounded border-gray-300 text-red-600 focus:ring-red-500"
                                    {{ in_array($deduction->id, old('deductions', [])) ? 'checked' : '' }}>

                                <div class="flex-1">

                                    <div class="font-semibold text-gray-800">

                                        {{ $deduction->name }}

                                    </div>

                                    <div class="text-sm text-gray-500 mt-1">

                                        {{ $deduction->description }}

                                    </div>

                                </div>

                                <div class="font-bold text-red-600">

                                    Rp {{ number_format($deduction->amount, 0, ',', '.') }}

                                </div>

                            </label>

                        @empty

                            <div class="text-center py-8 text-gray-400">

                                Belum ada data potongan.

                            </div>
                        @endforelse

                    </div>

                </div>



                {{-- ============================
                RINGKASAN GAJI
        ============================= --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

                    <div class="px-6 py-5 border-b">

                        <h2 class="text-lg font-semibold text-gray-800">

                            Ringkasan Penggajian

                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            Perhitungan otomatis.

                        </p>

                    </div>

                    <div class="p-6">

                        <div class="space-y-4">

                            <div class="flex justify-between">

                                <span class="text-gray-600">

                                    Gaji Pokok

                                </span>

                                <span id="summary_basic" class="font-semibold">

                                    Rp 0

                                </span>

                            </div>

                            <div class="flex justify-between">

                                <span class="text-gray-600">

                                    Tunjangan

                                </span>

                                <span id="summary_allowance" class="font-semibold">

                                    Rp 0

                                </span>

                            </div>

                            <div class="flex justify-between">

                                <span class="text-gray-600">

                                    Bonus

                                </span>

                                <span id="summary_bonus" class="font-semibold text-green-600">

                                    Rp 0

                                </span>

                            </div>

                            <div class="flex justify-between">

                                <span class="text-gray-600">

                                    Lembur

                                </span>

                                <span id="summary_overtime" class="font-semibold text-green-600">

                                    Rp 0

                                </span>

                            </div>

                            <div class="flex justify-between">

                                <span class="text-gray-600">

                                    Total Potongan

                                </span>

                                <span id="summary_deduction" class="font-semibold text-red-600">

                                    Rp 0

                                </span>

                            </div>

                            <hr>

                            <div class="flex justify-between text-lg">

                                <span class="font-bold text-gray-800">

                                    Total Gaji

                                </span>

                                <span id="summary_total" class="font-bold text-blue-600 text-2xl">

                                    Rp 0

                                </span>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- ============================
                TOMBOL
        ============================= --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

                    <div class="p-6 space-y-3">

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-3 font-semibold transition">

                            Simpan Penggajian

                        </button>

                        <button type="reset" class="w-full bg-gray-100 hover:bg-gray-200 rounded-xl py-3 font-semibold">

                            Reset Form

                        </button>

                        <a href="{{ route('payrolls.index') }}"
                            class="block w-full text-center border rounded-xl py-3 hover:bg-gray-50">

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>
        {{-- part 3 terakhir --}}
        {{-- ============================
        JAVASCRIPT
============================= --}}
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const employee = document.getElementById('employee');

            const basicSalaryDisplay = document.getElementById('basic_salary_display');
            const allowanceDisplay = document.getElementById('allowance_display');
            const positionDisplay = document.getElementById('position_name');

            const bonusInput = document.getElementById('bonus');
            const overtimeInput = document.getElementById('overtime');

            const deductionCheckboxes = document.querySelectorAll('.deduction-checkbox');

            const summaryBasic = document.getElementById('summary_basic');
            const summaryAllowance = document.getElementById('summary_allowance');
            const summaryBonus = document.getElementById('summary_bonus');
            const summaryOvertime = document.getElementById('summary_overtime');
            const summaryDeduction = document.getElementById('summary_deduction');
            const summaryTotal = document.getElementById('summary_total');

            function formatRupiah(number) {
                return 'Rp ' + Number(number).toLocaleString('id-ID');
            }

            function calculatePayroll() {
                let basic = 0;
                let allowance = 0;
                let bonus = Number(bonusInput.value) || 0;
                let overtime = Number(overtimeInput.value) || 0;
                let deduction = 0;

                if (employee.selectedIndex > 0) {

                    const option = employee.options[employee.selectedIndex];

                    basic = Number(option.dataset.basic);
                    allowance = Number(option.dataset.allowance);

                    positionDisplay.value = option.dataset.position;

                } else {

                    positionDisplay.value = '';

                }

                deductionCheckboxes.forEach(item => {

                    if (item.checked) {

                        deduction += Number(item.dataset.amount);

                    }

                });

                basicSalaryDisplay.value = formatRupiah(basic);

                allowanceDisplay.value = formatRupiah(allowance);

                summaryBasic.innerHTML = formatRupiah(basic);

                summaryAllowance.innerHTML = formatRupiah(allowance);

                summaryBonus.innerHTML = formatRupiah(bonus);

                summaryOvertime.innerHTML = formatRupiah(overtime);

                summaryDeduction.innerHTML = formatRupiah(deduction);

                let total = basic + allowance + bonus + overtime - deduction;

                summaryTotal.innerHTML = formatRupiah(total);
            }

            employee.addEventListener('change', calculatePayroll);

            bonusInput.addEventListener('input', calculatePayroll);

            overtimeInput.addEventListener('input', calculatePayroll);

            deductionCheckboxes.forEach(item => {

                item.addEventListener('change', calculatePayroll);

            });

            calculatePayroll();

        });
    </script>

@endsection
