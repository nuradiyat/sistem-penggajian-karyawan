<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    /**
     * Menampilkan daftar karyawan
     */
    public function index(Request $request)
    {
        try {

            $search = $request->search;

            $employees = Employee::with('position')
                ->when($search, function ($query) use ($search) {
                    $query->where('employee_number', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();

            return view('employees.index', compact(
                'employees',
                'search'
            ));
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal memuat data karyawan.'
            );
        }
    }

    /**
     * Form tambah karyawan
     */
    public function create()
    {
        $positions = Position::orderBy('name')->get();

        return view('employees.create', compact('positions'));
    }

    /**
     * Simpan data karyawan
     */
    public function store(Request $request)
    {
        $request->validate([
            'position_id' => 'required|exists:positions,id',
            'employee_number' => 'required|unique:employees,employee_number',
            'full_name' => 'required|max:100',
            'gender' => 'required|in:L,P',
            'phone' => 'required|max:20',
            'email' => 'required|email|unique:employees,email',
            'address' => 'required',
            'employment_status' => 'required',
            'join_date' => 'required|date',
        ]);

        try {

            Employee::create($request->all());

            return redirect()
                ->route('employees.index')
                ->with('success', 'Data karyawan berhasil ditambahkan.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data.');
        }
    }

    /**
     * Detail karyawan
     */
    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    /**
     * Form edit
     */
    public function edit(Employee $employee)
    {
        $positions = Position::orderBy('name')->get();

        return view('employees.edit', compact(
            'employee',
            'positions'
        ));
    }

    /**
     * Update data
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'position_id' => 'required|exists:positions,id',
            'employee_number' => 'required|unique:employees,employee_number,' . $employee->id,
            'full_name' => 'required|max:100',
            'gender' => 'required|in:L,P',
            'phone' => 'required|max:20',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'address' => 'required',
            'employment_status' => 'required',
            'join_date' => 'required|date',
        ]);

        try {

            $employee->update($request->all());

            return redirect()
                ->route('employees.index')
                ->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data.');
        }
    }

    /**
     * Hapus data
     */
    public function destroy(Employee $employee)
    {
        try {

            $employee->delete();

            return redirect()
                ->route('employees.index')
                ->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->with('error', 'Data gagal dihapus.');
        }
    }
}