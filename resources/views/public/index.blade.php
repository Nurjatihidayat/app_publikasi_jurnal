@extends('layouts.app')

@section('title', 'Direktori Dosen & Publikasi Ilmiah - Beranda')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden bg-gradient-to-b from-blue-900 via-indigo-950 to-slate-950 text-white py-20 px-4 sm:px-6 lg:px-8">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,rgba(59,130,246,0.1),transparent)]"></div>
    <div class="relative max-w-5xl mx-auto text-center">
        <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-300 border border-blue-500/20 mb-6">
            Portal Direktori Akademik
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-blue-200 bg-clip-text text-transparent">
            Direktori Dosen & Publikasi Ilmiah
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Jelajahi profil dosen, publikasi penelitian terkini, serta dokumentasi pengabdian kepada masyarakat oleh civitas akademika kami.
        </p>
    </div>
</div>

<!-- Search & Filter Area -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl p-5 sm:p-6">
        <form action="{{ route('home') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <!-- Search Name -->
            <div class="md:col-span-6 relative">
                <label for="search" class="sr-only">Cari Dosen</label>
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama dosen..." 
                       class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all">
            </div>

            <!-- Filter Program Studi -->
            <div class="md:col-span-4">
                <label for="prodi_id" class="sr-only">Program Studi</label>
                <select name="prodi_id" id="prodi_id" 
                        class="block w-full px-3.5 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all">
                    <option value="">Semua Program Studi</option>
                    @foreach($daftarProdi as $p)
                        <option value="{{ $p->id }}" {{ request('prodi_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_prodi }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Buttons -->
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-3 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-md transition-all">
                    Cari
                </button>
                @if(request()->anyFilled(['search', 'prodi_id']))
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center p-3 text-slate-500 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all" title="Reset filter">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.283 8H18"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Lecturers Directory Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($dosens->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm">
            <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-bold text-slate-800">Dosen Tidak Ditemukan</h3>
            <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">Kami tidak dapat menemukan dosen dengan kata kunci pencarian Anda. Silakan coba kata kunci lain.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($dosens as $dosen)
                <!-- Lecturer Card -->
                <div class="flex flex-col bg-white rounded-2xl border border-slate-100 hover:border-blue-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group overflow-hidden">
                    
                    <!-- Card Top Accent -->
                    <div class="h-2 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
 
                    <!-- Profile Info -->
                    <div class="p-6 flex-grow">
                        <div class="flex items-start space-x-4">
                            <!-- Avatar / Photo -->
                            <div class="flex-shrink-0">
                                @if($dosen->foto)
                                    <img src="{{ Storage::url($dosen->foto) }}" alt="{{ $dosen->nama }}" class="w-16 h-16 rounded-xl object-cover border border-slate-100 shadow-sm group-hover:scale-105 transition-transform">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-100 group-hover:scale-105 transition-transform">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
 
                            <!-- Bio Details -->
                            <div class="min-w-0 flex-1">
                                <h3 class="text-base font-bold text-slate-800 leading-snug group-hover:text-blue-600 transition-colors truncate" title="{{ $dosen->nama }}">
                                    {{ $dosen->nama }}
                                </h3>
                                <p class="text-xs text-slate-500 font-medium mt-0.5">NIDN: {{ $dosen->nidn ?? '-' }}</p>
                                <span class="inline-flex mt-2 items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                    {{ $dosen->programStudi ? $dosen->programStudi->nama_prodi : 'Program Studi -' }}
                                </span>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="my-4 border-t border-slate-100"></div>

                        <!-- Contact and IDs -->
                        <div class="space-y-2.5 text-xs text-slate-600">
                            <!-- Email -->
                            <div class="flex items-center space-x-2.5">
                                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span class="truncate" title="{{ $dosen->email }}">{{ $dosen->email }}</span>
                            </div>

                            <!-- Scholar ID -->
                            <div class="flex items-center space-x-2.5">
                                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5.89 12.55a4 4 0 006.11 0l3-1.63V15c0 1.66-3.13 3-7 3s-7-1.34-7-3v-4.08l4.89 2.63z"/>
                                </svg>
                                <span>Scholar ID: <strong class="text-slate-800 font-semibold">{{ $dosen->google_scholar_id ?? 'Belum tersedia' }}</strong></span>
                            </div>

                            <!-- SINTA ID -->
                            <div class="flex items-center space-x-2.5">
                                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>SINTA ID: <strong class="text-slate-800 font-semibold">{{ $dosen->sinta_id ?? 'Belum tersedia' }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Action -->
                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('public.dosen.show', $dosen->id) }}" class="w-full text-center px-4 py-2.5 text-xs font-bold text-blue-600 hover:text-white bg-white hover:bg-blue-600 border border-slate-200 hover:border-blue-600 rounded-xl shadow-sm transition-all">
                            Lihat Profil Lengkap
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $dosens->links() }}
        </div>
    @endif
</div>
@endsection
