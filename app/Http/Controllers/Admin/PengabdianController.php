<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Pengabdian;
use Illuminate\Http\Request;

class PengabdianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengabdian::with('dosen.user')->orderBy('tahun', 'desc');

        if ($request->filled('dosen_id')) {
            $query->where('dosen_id', $request->dosen_id);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $pengabdian = $query->paginate(10)->withQueryString();
        $dosen = Dosen::with('user')->get();

        return view('admin.pengabdian.index', compact('pengabdian', 'dosen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id'          => 'required|exists:dosen,id',
            'judul'             => 'required|string',
            'tahun'             => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'lokasi'            => 'required|string|max:255',
            'skema'             => 'required|string|max:255',
            'ketua'             => 'nullable|string|max:255',
            'anggota'           => 'nullable|string',
            'deskripsi'         => 'required|string',
            'link_dokumentasi'  => 'nullable|url|max:500',
        ]);

        Pengabdian::create($validated);

        return redirect()->route('admin.pengabdian.index')->with('success', 'Pengabdian berhasil ditambahkan.');
    }

    public function update(Request $request, Pengabdian $pengabdian)
    {
        $validated = $request->validate([
            'dosen_id'          => 'required|exists:dosen,id',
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

        return redirect()->route('admin.pengabdian.index')->with('success', 'Pengabdian berhasil diperbarui.');
    }

    public function destroy(Pengabdian $pengabdian)
    {
        $pengabdian->delete();

        return redirect()->route('admin.pengabdian.index')->with('success', 'Pengabdian berhasil dihapus.');
    }
}
