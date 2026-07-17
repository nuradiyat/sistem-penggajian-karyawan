<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Deduction;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayrollController extends Controller
{
    protected PayrollService $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    /**
     * Menampilkan daftar penggajian
     */
    public function index(Request $request)
    {
        try {

            $search = $request->search;
            $month = $request->month;
            $year = $request->year;

            $payrolls = Payroll::with('employee')

                ->when($search, function ($query) use ($search) {

                    $query->whereHas('employee', function ($employee) use ($search) {

                        $employee->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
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

            return view('payrolls.index', compact(
                'payrolls',
                'search',
                'month',
                'year'
            ));
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal memuat data penggajian.'
            );
        }
    }

    /**
     * Form tambah penggajian
     */
    public function create()
    {
        $employees = Employee::orderBy('full_name')->get();

        $deductions = Deduction::orderBy('name')->get();

        return view(
            'payrolls.create',
            compact(
                'employees',
                'deductions'
            )
        );
    }

    /**
     * Simpan penggajian
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'employee_id' => 'required|exists:employees,id',

            'payroll_date' => 'required|date',

            'bonus' => 'nullable|numeric|min:0',

            'overtime' => 'nullable|numeric|min:0',

            'deductions' => 'nullable|array',

        ]);

        DB::beginTransaction();

        try {

            $this->payrollService->store($validated);

            DB::commit();

            return redirect()
                ->route('payrolls.index')
                ->with(
                    'success',
                    'Penggajian berhasil disimpan.'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Penggajian gagal disimpan.'
                );
        }
    }

    /**
     * Detail penggajian
     */
    public function show(Payroll $payroll)
    {
        $payroll->load(
            'employee.position',
            'payrollDeductions.deduction'
        );

        return view(
            'payrolls.show',
            compact('payroll')
        );
    }

    /**
     * Hapus penggajian
     */
    public function destroy(Payroll $payroll)
    {
        DB::beginTransaction();

        try {

            $payroll->payrollDeductions()->delete();

            $payroll->delete();

            DB::commit();

            return redirect()
                ->route('payrolls.index')
                ->with(
                    'success',
                    'Data berhasil dihapus.'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error($e);

            return back()->with(
                'error',
                'Data gagal dihapus.'
            );
        }
    }
}