<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            [
                'name' => 'Manager',
                'basic_salary' => 8000000,
                'allowance' => 2000000,
                'description' => 'Manajer Perusahaan',
            ],
            [
                'name' => 'Supervisor',
                'basic_salary' => 6500000,
                'allowance' => 1500000,
                'description' => 'Supervisor Operasional',
            ],
            [
                'name' => 'Staff IT',
                'basic_salary' => 5500000,
                'allowance' => 1000000,
                'description' => 'Staff Teknologi Informasi',
            ],
            [
                'name' => 'Staff Administrasi',
                'basic_salary' => 4500000,
                'allowance' => 800000,
                'description' => 'Staff Administrasi',
            ],
            [
                'name' => 'Operator',
                'basic_salary' => 4000000,
                'allowance' => 500000,
                'description' => 'Operator Produksi',
            ],
        ];

        foreach ($positions as $position) {
            Position::create($position);
        }
    }
}
