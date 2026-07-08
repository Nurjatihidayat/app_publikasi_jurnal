<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Penelitian;
use App\Models\Pengabdian;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_dosen' => Dosen::count(),
            'total_prodi' => ProgramStudi::count(),
            'total_penelitian' => Penelitian::count(),
            'total_pengabdian' => Pengabdian::count(),
        ];

        // For Chart.js - get publications by year
        $penelitianPerTahun = Penelitian::selectRaw('tahun, count(*) as count')->groupBy('tahun')->orderBy('tahun')->pluck('count', 'tahun')->toArray();
        $pengabdianPerTahun = Pengabdian::selectRaw('tahun, count(*) as count')->groupBy('tahun')->orderBy('tahun')->pluck('count', 'tahun')->toArray();

        $years = array_unique(array_merge(array_keys($penelitianPerTahun), array_keys($pengabdianPerTahun)));
        sort($years);

        $chartData = [
            'labels' => $years,
            'penelitian' => [],
            'pengabdian' => []
        ];

        foreach ($years as $year) {
            $chartData['penelitian'][] = $penelitianPerTahun[$year] ?? 0;
            $chartData['pengabdian'][] = $pengabdianPerTahun[$year] ?? 0;
        }

        return view('admin.dashboard', compact('stats', 'chartData'));
    }
}
