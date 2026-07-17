<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PositionController extends Controller
{
    /**
     * Menampilkan daftar jabatan
     */
    public function index(Request $request)
    {
        try {

            $search = $request->search;

            $positions = Position::when($search, function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%");
            })
                ->latest()
                ->paginate(10)
                ->withQueryString();

            return view('positions.index', compact(
                'positions',
                'search'
            ));
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal memuat data jabatan.'
            );
        }
    }

    /**
     * Form tambah jabatan
     */
    public function create()
    {
        return view('positions.create');
    }

    /**
     * Simpan jabatan
     */
    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|max:100|unique:positions,name',
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'required|numeric|min:0',
            'description' => 'nullable|max:255',

        ]);

        try {

            Position::create($request->all());

            return redirect()
                ->route('positions.index')
                ->with('success', 'Data jabatan berhasil ditambahkan.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data.');
        }
    }

    /**
     * Detail jabatan
     */
    public function show(Position $position)
    {
        return view('positions.show', compact('position'));
    }

    /**
     * Form edit jabatan
     */
    public function edit(Position $position)
    {
        return view('positions.edit', compact('position'));
    }

    /**
     * Update jabatan
     */
    public function update(Request $request, Position $position)
    {
        $request->validate([

            'name' => 'required|max:100|unique:positions,name,' . $position->id,
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'required|numeric|min:0',
            'description' => 'nullable|max:255',

        ]);

        try {

            $position->update($request->all());

            return redirect()
                ->route('positions.index')
                ->with('success', 'Data jabatan berhasil diperbarui.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data.');
        }
    }

    /**
     * Hapus jabatan
     */
    public function destroy(Position $position)
    {
        try {

            if ($position->employees()->exists()) {

                return back()->with(
                    'error',
                    'Jabatan masih digunakan oleh karyawan.'
                );
            }

            $position->delete();

            return redirect()
                ->route('positions.index')
                ->with('success', 'Data jabatan berhasil dihapus.');
        } catch (\Exception $e) {

            Log::error($e);

            return back()->with(
                'error',
                'Gagal menghapus data.'
            );
        }
    }
}