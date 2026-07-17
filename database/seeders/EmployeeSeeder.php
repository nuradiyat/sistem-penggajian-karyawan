<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [];

        $names = [
            'Andi Saputra',
            'Budi Santoso',
            'Citra Lestari',
            'Dedi Kurniawan',
            'Eka Pratama',
            'Fajar Nugroho',
            'Gina Putri',
            'Hendra Wijaya',
            'Indah Permata',
            'Joko Susilo',
            'Kevin Adrian',
            'Lina Marlina',
            'Maya Sari',
            'Nanda Putra',
            'Rizky Hidayat',
            'Sinta Dewi',
            'Taufik Hidayat',
            'Vina Oktavia',
            'Yoga Prasetyo',
            'Zahra Aulia',
        ];

        foreach ($names as $index => $name) {

            $employees[] = [
                'position_id' => rand(1, 5),
                'employee_number' => 'EMP' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'full_name' => $name,
                'gender' => rand(0, 1) ? 'L' : 'P',
                'phone' => '08' . rand(111111111, 999999999),
                'email' => strtolower(str_replace(' ', '', $name)) . '@gmail.com',
                'address' => 'Tangerang',
                'employment_status' => 'Tetap',
                'join_date' => now()->subDays(rand(100, 1500)),
            ];
        }

        Employee::insert($employees);
    }
}