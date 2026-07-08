<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama dashboard dosen
     */
    public function index()
    {
        $user = Auth::user();
        $dosen = $user->dosen;
        
        $jumlahPenelitian = $dosen ? $dosen->penelitian()->count() : 0;
        $jumlahPengabdian = $dosen ? $dosen->pengabdian()->count() : 0;

        return view('dashboard.index', compact('user', 'dosen', 'jumlahPenelitian', 'jumlahPengabdian'));
    }
}
