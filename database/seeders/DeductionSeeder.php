<?php

namespace Database\Seeders;

use App\Models\Deduction;
use Illuminate\Database\Seeder;

class DeductionSeeder extends Seeder
{
    /**
     * Seed data potongan.
     */
    public function run(): void
    {
        $deductions = [
            [
                'name' => 'BPJS Kesehatan',
                'amount' => 100000,
                'description' => 'Potongan iuran BPJS Kesehatan.',
            ],
            [
                'name' => 'BPJS Ketenagakerjaan',
                'amount' => 75000,
                'description' => 'Potongan iuran BPJS Ketenagakerjaan.',
            ],
            [
                'name' => 'PPh 21',
                'amount' => 250000,
                'description' => 'Potongan Pajak Penghasilan (PPh Pasal 21).',
            ],
            [
                'name' => 'Keterlambatan',
                'amount' => 50000,
                'description' => 'Potongan akibat keterlambatan kehadiran.',
            ],
            [
                'name' => 'Kasbon',
                'amount' => 150000,
                'description' => 'Potongan pembayaran kasbon karyawan.',
            ],
        ];

        foreach ($deductions as $deduction) {
            Deduction::create($deduction);
        }
    }
}