<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan penggajian
     */
    public function index(Request $request)
    {
        try {

            $search = $request->search;
            $employee = $request->employee;
            $month = $request->month;
            $year = $request->year;

            $employees = Employee::orderBy('full_name')->get();

            $reports = Payroll::with([
                    'employee',
                    'employee.position'
                ])

                ->when($search, function ($query) use ($search) {

                    $query->whereHas('employee', function ($employee) use ($search) {

                        $employee->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");

                    });

                })

                ->when($employee, function ($query) use ($employee) {

                    $query->where('employee_id', $employee);

                })

                ->when($month, function ($query) use ($month) {

                    $query->whereMonth('payroll_date', $month);

                })

                ->when($year, function ($query) use ($year) {

                    $query->whereYear('payroll_date', $year);

                })

                ->latest()
                ->paginate(10)
                ->withQueryString();

            return view('reports.index', compact(

                'reports',
                'employees',
                'search',
                'employee',
                'month',
                'year'

            ));

        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal menampilkan laporan.'
            );

        }
    }

    /**
     * Detail laporan
     */
    public function show(Payroll $payroll)
    {
        try {

            $payroll->load([
                'employee',
                'employee.position',
                'payrollDeductions.deduction'
            ]);

            return view(
                'reports.show',
                compact('payroll')
            );

        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Detail laporan tidak ditemukan.'
            );

        }
    }

    /**
     * Cetak laporan
     */
    public function print(Request $request)
    {
        try {

            $reports = Payroll::with([
                'employee',
                'employee.position'
            ])

            ->when($request->month, function ($query) use ($request) {

                $query->whereMonth(
                    'payroll_date',
                    $request->month
                );

            })

            ->when($request->year, function ($query) use ($request) {

                $query->whereYear(
                    'payroll_date',
                    $request->year
                );

            })

            ->get();

            return view(
                'reports.print',
                compact('reports')
            );

        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Cetak laporan gagal.'
            );

        }
    }
}