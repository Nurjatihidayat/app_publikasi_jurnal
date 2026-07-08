<?php

namespace App\Http\Controllers;

use App\Models\Pengabdian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengabdianController extends Controller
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
        $pengabdian = $dosen->pengabdian()->orderBy('tahun', 'desc')->paginate(10);
        return view('dashboard.pengabdian.index', compact('pengabdian'));
    }

    public function create()
    {
        $this->getDosenOrRedirect();
        return view('dashboard.pengabdian.create');
    }

    public function store(Request $request)
    {
        $dosen = $this->getDosenOrRedirect();
        
        $validated = $request->validate([
            'judul'             => 'required|string',
            'tahun'             => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'lokasi'            => 'required|string|max:255',
            'skema'             => 'required|string|max:255',
            'ketua'             => 'nullable|string|max:255',
            'anggota'           => 'nullable|string',
            'deskripsi'         => 'required|string',
            'link_dokumentasi'  => 'nullable|url|max:500',
        ]);

        $dosen->pengabdian()->create($validated);

        return redirect()->route('dashboard.pengabdian.index')
            ->with('success', 'Data pengabdian berhasil ditambahkan.');
    }

    public function edit(Pengabdian $pengabdian)
    {
        $dosen = $this->getDosenOrRedirect();
        if ($pengabdian->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit data ini.');
        }

        return view('dashboard.pengabdian.edit', compact('pengabdian'));
    }

    public function update(Request $request, Pengabdian $pengabdian)
    {
        $dosen = $this->getDosenOrRedirect();
        if ($pengabdian->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak memiliki hak untuk memperbarui data ini.');
        }

        $validated = $request->validate([
            'judul'             => 'required|string',
            'tahun'             => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'lokasi'            => 'required|string|max:255',
            'skema'             => 'required|string|max:255',
            'ketua'             => 'nullable|string|max:255',
            'anggota'           => 'nullable|string',
            'deskripsi'         => 'required|string',
            'link_dokumentasi'  => 'nullable|url|max:500',
        ]);

        $pengabdian->update($validated);

        return redirect()->route('dashboard.pengabdian.index')
            ->with('success', 'Data pengabdian berhasil diperbarui.');
    }

    public function destroy(Pengabdian $pengabdian)
    {
        $dosen = $this->getDosenOrRedirect();
        if ($pengabdian->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus data ini.');
        }

        $pengabdian->delete();

        return redirect()->route('dashboard.pengabdian.index')
            ->with('success', 'Data pengabdian berhasil dihapus.');
    }
}
