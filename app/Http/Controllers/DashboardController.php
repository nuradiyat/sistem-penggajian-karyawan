<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use App\Models\Deduction;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard
     */
    public function index()
    {
        try {

            $user = Auth::user();

            // Statistik Dashboard
            $totalEmployees = Employee::count();
            $totalPositions = Position::count();
            $totalDeductions = Deduction::count();
            $totalPayrolls = Payroll::count();

            // Total Pengeluaran Gaji
            $totalSalary = Payroll::sum('net_salary');

            // Penggajian Terbaru
            $latestPayrolls = Payroll::with('employee')
                ->latest()
                ->take(5)
                ->get();

            // Karyawan Terbaru
            $latestEmployees = Employee::latest()
                ->take(5)
                ->get();

            return view('dashboard.index', compact(
                'user',
                'totalEmployees',
                'totalPositions',
                'totalDeductions',
                'totalPayrolls',
                'totalSalary',
                'latestPayrolls',
                'latestEmployees'
            ));

        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal memuat Dashboard.'
            );
        }
    }
}