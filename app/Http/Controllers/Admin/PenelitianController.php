<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Penelitian;
use Illuminate\Http\Request;

class PenelitianController extends Controller
{
    public function index(Request $request)
    {
        $query = Penelitian::with('dosen.user')->orderBy('tahun', 'desc');

        if ($request->filled('dosen_id')) {
            $query->where('dosen_id', $request->dosen_id);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $penelitian = $query->paginate(10)->withQueryString();
        $dosen = Dosen::with('user')->get();

        return view('admin.penelitian.index', compact('penelitian', 'dosen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id'        => 'required|exists:dosen,id',
            'judul'           => 'required|string',
            'tahun'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'jenis_publikasi' => 'required|string|max:255',
            'nama_jurnal'     => 'required|string|max:255',
            'penulis'         => 'required|string|max:255',
            'abstrak'         => 'nullable|string',
            'kata_kunci'      => 'nullable|string|max:255',
            'link_publikasi'  => 'nullable|url|max:500',
        ]);

        Penelitian::create($validated);

        return redirect()->route('admin.penelitian.index')->with('success', 'Penelitian berhasil ditambahkan.');
    }

    public function update(Request $request, Penelitian $penelitian)
    {
        $validated = $request->validate([
            'dosen_id'        => 'required|exists:dosen,id',
            'judul'           => 'required|string',
            'tahun'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'jenis_publikasi' => 'required|string|max:255',
            'nama_jurnal'     => 'required|string|max:255',
            'penulis'         => 'required|string|max:255',
            'abstrak'         => 'nullable|string',
            'kata_kunci'      => 'nullable|string|max:255',
            'link_publikasi'  => 'nullable|url|max:500',
        ]);

        $penelitian->update($validated);

        return redirect()->route('admin.penelitian.index')->with('success', 'Penelitian berhasil diperbarui.');
    }

    public function destroy(Penelitian $penelitian)
    {
        $penelitian->delete();

        return redirect()->route('admin.penelitian.index')->with('success', 'Penelitian berhasil dihapus.');
    }
}
