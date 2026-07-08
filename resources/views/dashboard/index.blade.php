@extends('layouts.dashboard')

@section('title', 'Dashboard Dosen - Ringkasan')

@section('dashboard_content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                Selamat Datang, {{ $user->nama }}
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola riwayat publikasi ilmiah dan kegiatan pengabdian masyarakat Anda secara mandiri di sini.
            </p>
        </div>
        <a href="{{ route('dashboard.profile') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition-all">
            Kelola Profil
        </a>
    </div>

    @if(!$dosen)
        <div class="bg-amber-50 border border-amber-200 p-6 rounded-2xl">
            <h3 class="text-amber-800 font-bold text-lg mb-2">Profil Belum Lengkap!</h3>
            <p class="text-amber-700 text-sm">Anda belum memiliki data profil Dosen yang terkait dengan akun ini. Beberapa fitur mungkin tidak dapat digunakan. Silakan hubungi Administrator untuk melengkapi data profil Anda atau lengkapi melalui menu Profil.</p>
        </div>
    @else
        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Stat Penelitian -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                <div class="space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Penelitian</span>
                    <p class="text-3xl font-extrabold text-slate-900">{{ $jumlahPenelitian }}</p>
                    <a href="{{ route('dashboard.penelitian.index') }}" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-700 mt-2">
                        Kelola Penelitian →
                    </a>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>

            <!-- Stat Pengabdian -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                <div class="space-y-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pengabdian</span>
                    <p class="text-3xl font-extrabold text-slate-900">{{ $jumlahPengabdian }}</p>
                    <a href="{{ route('dashboard.pengabdian.index') }}" class="inline-flex items-center text-xs font-semibold text-indigo-600 hover:text-indigo-700 mt-2">
                        Kelola Pengabdian →
                    </a>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Quick Shortcuts Card -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-8 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Informasi Profil & ID</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- NIDN -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 flex flex-col justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">NIDN</span>
                    <p class="text-lg font-bold text-slate-850 mt-1">{{ $dosen->nidn ?? 'Belum diisi' }}</p>
                </div>

                <!-- Google Scholar ID -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 flex flex-col justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Google Scholar ID</span>
                    <p class="text-lg font-bold text-slate-850 mt-1 truncate" title="{{ $dosen->google_scholar_id }}">{{ $dosen->google_scholar_id ?? 'Belum diisi' }}</p>
                </div>

                <!-- SINTA ID -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 flex flex-col justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">SINTA ID</span>
                    <p class="text-lg font-bold text-slate-850 mt-1">{{ $dosen->sinta_id ?? 'Belum diisi' }}</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
