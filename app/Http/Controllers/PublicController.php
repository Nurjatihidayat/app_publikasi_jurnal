<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Tampilkan halaman beranda (daftar dosen)
     */
    public function index(Request $request)
    {
        $query = Dosen::with('programStudi');

        // Fitur Search Nama
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Prodi
        if ($request->filled('prodi_id')) {
            $query->where('prodi_id', $request->prodi_id);
        }

        // Ambil daftar prodi untuk filter dropdown
        $daftarProdi = \App\Models\ProgramStudi::orderBy('nama_prodi')->get();

        // Pagination 6 dosen per halaman
        $dosens = $query->paginate(6)->withQueryString();

        return view('public.index', compact('dosens', 'daftarProdi'));
    }

    /**
     * Tampilkan detail profil dosen beserta penelitian & pengabdian
     */
    public function show(Dosen $dosen)
    {
        // Paginate penelitian dan pengabdian secara terpisah
        $penelitian = $dosen->penelitian()
            ->orderBy('tahun', 'desc')
            ->paginate(5, ['*'], 'page_penelitian')
            ->withQueryString();

        $pengabdian = $dosen->pengabdian()
            ->orderBy('tahun', 'desc')
            ->paginate(5, ['*'], 'page_pengabdian')
            ->withQueryString();

        return view('public.show', compact('dosen', 'penelitian', 'pengabdian'));
    }
}
