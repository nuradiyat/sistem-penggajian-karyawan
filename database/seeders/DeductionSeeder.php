<?php

namespace Database\Seeders;

use App\Models\Deduction;
use Illuminate\Database\Seeder;

class DeductionSeeder extends Seeder
{
    public function run(): void
    {
        Deduction::insert([
            [
                'name' => 'BPJS Kesehatan',
                'amount' => 100000,
                'description' => 'Potongan BPJS Kesehatan',
            ],
            [
                'name' => 'BPJS Ketenagakerjaan',
                'amount' => 75000,
                'description' => 'Potongan BPJS Ketenagakerjaan',
            ],
            [
                'name' => 'PPh 21',
                'amount' => 250000,
                'description' => 'Potongan Pajak',
            ],
            [
                'name' => 'Keterlambatan',
                'amount' => 50000,
                'description' => 'Potongan Keterlambatan',
            ],
        ]);
    }
}