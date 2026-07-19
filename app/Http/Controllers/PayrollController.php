<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Payroll;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    /**
     * Payroll Service
     */
    protected PayrollService $payrollService;

    /**
     * Constructor
     */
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
            $month  = $request->month;
            $year   = $request->year;

            $payrolls = Payroll::with('employee')

                ->when($search, function ($query) use ($search) {

                    $query->whereHas('employee', function ($employee) use ($search) {

                        $employee->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
                })

                ->when($month, function ($query) use ($month) {

                    $query->whereMonth('payroll_period', $month);
                })

                ->when($year, function ($query) use ($year) {

                    $query->whereYear('payroll_period', $year);
                })

                ->orderByDesc('payroll_period')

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
        $employees = Employee::with('position')
            ->orderBy('full_name')
            ->get();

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
     * Simpan data penggajian
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'employee_id' => 'required|exists:employees,id',

            'payroll_period' => 'required|date',

            'bonus' => 'nullable|numeric|min:0',

            'overtime' => 'nullable|numeric|min:0',

            'deductions' => 'nullable|array',

            'deductions.*' => 'exists:deductions,id',

        ]);

        DB::beginTransaction();

        try {

            $this->payrollService->store($validated);

            DB::commit();

            return redirect()
                ->route('payrolls.index')
                ->with(
                    'success',
                    'Data penggajian berhasil disimpan.'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data penggajian gagal disimpan.'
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
     * Cetak Slip Gaji PDF
     */
    public function print(Payroll $payroll)
    {
        try {

            $payroll->load(
                'employee.position',
                'payrollDeductions.deduction'
            );

            $pdf = Pdf::loadView(
                'payrolls.pdf',
                compact('payroll')
            );

            $pdf->setPaper('A4', 'portrait');

            return $pdf->stream(
                'Slip-Gaji-' .
                    $payroll->employee->employee_number .
                    '.pdf'
            );
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Slip gaji gagal dicetak.'
            );
        }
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
                    'Data penggajian berhasil dihapus.'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error($e);

            return back()->with(
                'error',
                'Data penggajian gagal dihapus.'
            );
        }
    }
}
