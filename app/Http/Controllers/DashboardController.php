<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Position;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard.
     */
    public function index()
    {
        try {

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login');
            }

            /*
            |--------------------------------------------------------------------------
            | Statistik
            |--------------------------------------------------------------------------
            */

            $totalEmployees  = Employee::count();
            $totalPositions  = Position::count();
            $totalDeductions = Deduction::count();
            $totalPayrolls   = Payroll::count();

            // Sesuai dengan nama kolom di database
            $totalSalary = Payroll::sum('total_salary');

            /*
            |--------------------------------------------------------------------------
            | Data Terbaru
            |--------------------------------------------------------------------------
            */

            $latestPayrolls = Payroll::with('employee')
                ->latest()
                ->take(5)
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Data khusus Administrator
            |--------------------------------------------------------------------------
            */

            $latestEmployees = collect();

            if ($user->role === 'Administrator') {

                $latestEmployees = Employee::with('position')
                    ->latest()
                    ->take(5)
                    ->get();
            }

            /*
            |--------------------------------------------------------------------------
            | View
            |--------------------------------------------------------------------------
            */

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
        } catch (\Throwable $e) {

            Log::error('Dashboard Error', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return redirect()->back()->with(
                'error',
                'Terjadi kesalahan saat memuat dashboard.'
            );
        }
    }
}