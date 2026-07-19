<?php

namespace App\Services;

use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollDeduction;

class PayrollService
{
    /**
     * Simpan transaksi penggajian
     */
    public function store(array $data): Payroll
    {
        // Ambil data karyawan beserta jabatan
        $employee = Employee::with('position')
            ->findOrFail($data['employee_id']);

        // Gaji Pokok
        $basicSalary = $employee->position->basic_salary;

        // Tunjangan
        $allowance = $employee->position->allowance;

        // Bonus
        $bonus = $data['bonus'] ?? 0;

        // Lembur
        $overtime = $data['overtime'] ?? 0;

        // Catatan
        $notes = $data['notes'] ?? null;

        // Total Potongan
        $totalDeduction = 0;

        if (!empty($data['deductions'])) {

            $totalDeduction = Deduction::whereIn(
                'id',
                $data['deductions']
            )->sum('amount');
        }

        // Hitung Total Gaji
        $totalSalary =
            $basicSalary
            + $allowance
            + $bonus
            + $overtime
            - $totalDeduction;

        // Simpan Payroll
        $payroll = Payroll::create([

            'employee_id'      => $employee->id,

            'payroll_period'   => $data['payroll_period'],

            'basic_salary'     => $basicSalary,

            'allowance'        => $allowance,

            'bonus'            => $bonus,

            'overtime'         => $overtime,

            'total_deduction'  => $totalDeduction,

            'total_salary'     => $totalSalary,

            'notes'            => $notes,

        ]);

        // Simpan Detail Potongan
        if (!empty($data['deductions'])) {

            foreach ($data['deductions'] as $deductionId) {

                $deduction = Deduction::findOrFail($deductionId);

                PayrollDeduction::create([

                    'payroll_id'   => $payroll->id,

                    'deduction_id' => $deduction->id,

                    'amount'       => $deduction->amount,

                ]);
            }
        }

        return $payroll;
    }
}