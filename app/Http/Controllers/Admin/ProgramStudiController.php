<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index()
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->paginate(10);
        return view('admin.program-studi.index', compact('programStudi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
        ]);

        ProgramStudi::create($validated);

        return redirect()->route('admin.program-studi.index')->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramStudi $programStudi)
    {
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
        ]);

        $programStudi->update($validated);

        return redirect()->route('admin.program-studi.index')->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $programStudi)
    {
        if ($programStudi->dosen()->count() > 0) {
            return redirect()->route('admin.program-studi.index')->with('error', 'Program Studi tidak bisa dihapus karena masih digunakan oleh Dosen.');
        }

        $programStudi->delete();

        return redirect()->route('admin.program-studi.index')->with('success', 'Program Studi berhasil dihapus.');
    }
}
