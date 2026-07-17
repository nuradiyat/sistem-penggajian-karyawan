<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeductionController extends Controller
{
    /**
     * Menampilkan daftar potongan
     */
    public function index(Request $request)
    {
        try {

            $search = $request->search;

            $deductions = Deduction::when($search, function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
                ->latest()
                ->paginate(10)
                ->withQueryString();

            return view('deductions.index', compact(
                'deductions',
                'search'
            ));
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal memuat data potongan.'
            );
        }
    }

    /**
     * Form tambah potongan
     */
    public function create()
    {
        return view('deductions.create');
    }

    /**
     * Simpan potongan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|max:100|unique:deductions,name',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|max:255',

        ]);

        try {

            Deduction::create($validated);

            return redirect()
                ->route('deductions.index')
                ->with('success', 'Data potongan berhasil ditambahkan.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan data.'
                );
        }
    }

    /**
     * Detail potongan
     */
    public function show(Deduction $deduction)
    {
        return view('deductions.show', compact('deduction'));
    }

    /**
     * Form edit potongan
     */
    public function edit(Deduction $deduction)
    {
        return view('deductions.edit', compact('deduction'));
    }

    /**
     * Update potongan
     */
    public function update(Request $request, Deduction $deduction)
    {
        $validated = $request->validate([

            'name' => 'required|max:100|unique:deductions,name,' . $deduction->id,
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|max:255',

        ]);

        try {

            $deduction->update($validated);

            return redirect()
                ->route('deductions.index')
                ->with('success', 'Data potongan berhasil diperbarui.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal memperbarui data.'
                );
        }
    }

    /**
     * Hapus potongan
     */
    public function destroy(Deduction $deduction)
    {
        try {

            if ($deduction->payrollDeductions()->exists()) {

                return back()->with(
                    'error',
                    'Potongan masih digunakan pada data penggajian.'
                );
            }

            $deduction->delete();

            return redirect()
                ->route('deductions.index')
                ->with(
                    'success',
                    'Data potongan berhasil dihapus.'
                );
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal menghapus data.'
            );
        }
    }
}