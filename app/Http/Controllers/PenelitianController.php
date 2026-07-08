<?php

namespace App\Http\Controllers;

use App\Models\Penelitian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenelitianController extends Controller
{
    private function getDosenOrRedirect()
    {
        $dosen = Auth::user()->dosen;
        if (!$dosen) {
            abort(redirect()->route('dashboard.profile')->with('error', 'Silakan lengkapi profil Anda terlebih dahulu.'));
        }
        return $dosen;
    }

    public function index()
    {
        $dosen = $this->getDosenOrRedirect();
        $penelitian = $dosen->penelitian()->orderBy('tahun', 'desc')->paginate(10);
        return view('dashboard.penelitian.index', compact('penelitian'));
    }

    public function create()
    {
        $this->getDosenOrRedirect();
        return view('dashboard.penelitian.create');
    }

    public function store(Request $request)
    {
        $dosen = $this->getDosenOrRedirect();
        
        $validated = $request->validate([
            'judul'           => 'required|string',
            'tahun'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'jenis_publikasi' => 'required|string|max:255',
            'nama_jurnal'     => 'required|string|max:255',
            'penulis'         => 'required|string|max:255',
            'abstrak'         => 'nullable|string',
            'kata_kunci'      => 'nullable|string|max:255',
            'link_publikasi'  => 'nullable|url|max:500',
        ]);

        $dosen->penelitian()->create($validated);

        return redirect()->route('dashboard.penelitian.index')
            ->with('success', 'Data penelitian berhasil ditambahkan.');
    }

    public function edit(Penelitian $penelitian)
    {
        $dosen = $this->getDosenOrRedirect();
        if ($penelitian->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit data ini.');
        }

        return view('dashboard.penelitian.edit', compact('penelitian'));
    }

    public function update(Request $request, Penelitian $penelitian)
    {
        $dosen = $this->getDosenOrRedirect();
        if ($penelitian->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak memiliki hak untuk memperbarui data ini.');
        }

        $validated = $request->validate([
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

        return redirect()->route('dashboard.penelitian.index')
            ->with('success', 'Data penelitian berhasil diperbarui.');
    }

    public function destroy(Penelitian $penelitian)
    {
        $dosen = $this->getDosenOrRedirect();
        if ($penelitian->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus data ini.');
        }

        $penelitian->delete();

        return redirect()->route('dashboard.penelitian.index')
            ->with('success', 'Data penelitian berhasil dihapus.');
    }
}
