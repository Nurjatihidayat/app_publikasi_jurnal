@extends('layouts.app')

@section('title', 'Profil ' . $dosen->nama)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ activeTab: '{{ request('page_pengabdian') ? 'pengabdian' : 'penelitian' }}' }">
    
    <!-- Breadcrumb -->
    <nav class="flex mb-6 text-sm text-slate-500" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:text-blue-600 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Beranda
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-slate-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 md:ml-2 font-medium text-slate-800">{{ $dosen->nama }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Profile Header Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8 mb-8">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6 md:gap-8">
            <!-- Foto Profil -->
            <div class="flex-shrink-0">
                @if($dosen->foto)
                    <img src="{{ Storage::url($dosen->foto) }}" alt="{{ $dosen->nama }}" class="w-32 h-32 md:w-36 md:h-36 rounded-2xl object-cover border-4 border-slate-50 shadow-md">
                @else
                    <div class="w-32 h-32 md:w-36 md:h-36 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Profile Info -->
            <div class="flex-grow text-center md:text-left">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 mb-3">
                    {{ $dosen->programStudi ? $dosen->programStudi->nama_prodi : 'Program Studi -' }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                    {{ $dosen->nama }}
                </h1>
                <p class="text-sm font-semibold text-slate-500 mt-1">NIDN: {{ $dosen->nidn ?? '-' }}</p>
                <p class="text-sm text-slate-600 mt-2 flex items-center justify-center md:justify-start gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    {{ $dosen->email }}
                </p>

                <!-- Divider -->
                <div class="my-6 border-t border-slate-100"></div>

                <!-- Action Links -->
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <!-- Google Scholar -->
                    @if($dosen->google_scholar_id)
                        <a href="https://scholar.google.com/citations?user={{ $dosen->google_scholar_id }}" target="_blank" rel="noopener noreferrer" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 text-slate-700 hover:text-slate-950 rounded-xl text-xs font-bold shadow-sm transition-all">
                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5.89 12.55a4 4 0 006.11 0l3-1.63V15c0 1.66-3.13 3-7 3s-7-1.34-7-3v-4.08l4.89 2.63z"/>
                            </svg>
                            Buka Google Scholar
                        </a>
                    @else
                        <button disabled class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-50 text-slate-400 border border-slate-200 rounded-xl text-xs font-semibold cursor-not-allowed">
                            Google Scholar (Belum tersedia)
                        </button>
                    @endif

                    <!-- SINTA -->
                    @if($dosen->sinta_id)
                        <a href="https://sinta.kemdikbud.go.id/authors/profile/{{ $dosen->sinta_id }}" target="_blank" rel="noopener noreferrer" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-50 hover:bg-blue-100/80 text-blue-700 hover:text-blue-800 rounded-xl text-xs font-bold shadow-sm transition-all">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Buka SINTA
                        </a>
                    @else
                        <button disabled class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-50 text-slate-400 border border-slate-200 rounded-xl text-xs font-semibold cursor-not-allowed">
                            SINTA (Belum tersedia)
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Section Tabs -->
    <div class="border-b border-slate-200 mb-8">
        <div class="flex space-x-8">
            <button @click="activeTab = 'penelitian'" 
                    :class="activeTab === 'penelitian' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="py-4 px-1 border-b-2 font-bold text-sm sm:text-base transition-all focus:outline-none flex items-center gap-2">
                Penelitian
                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">{{ $penelitian->total() }}</span>
            </button>
            <button @click="activeTab = 'pengabdian'" 
                    :class="activeTab === 'pengabdian' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="py-4 px-1 border-b-2 font-bold text-sm sm:text-base transition-all focus:outline-none flex items-center gap-2">
                Pengabdian Masyarakat
                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">{{ $pengabdian->total() }}</span>
            </button>
        </div>
    </div>

    <!-- Tab Contents -->
    <div>
        <!-- Tab Penelitian -->
        <div x-show="activeTab === 'penelitian'" x-transition>
            @if($penelitian->isEmpty())
                <div class="text-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-4 text-base font-bold text-slate-700">Belum Ada Data Penelitian</h3>
                    <p class="mt-2 text-sm text-slate-400">Dosen yang bersangkutan belum mengunggah riwayat publikasi penelitian.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($penelitian as $item)
                        <!-- Card Penelitian -->
                        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md hover:border-blue-100 transition-all">
                            <div class="flex flex-wrap justify-between items-start gap-4">
                                <div class="space-y-2 flex-grow max-w-4xl">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->sebagai_ketua ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $item->sebagai_ketua ? 'Ketua Peneliti' : 'Anggota' }}
                                        </span>
                                        <span class="text-xs text-slate-400 font-semibold">Tahun {{ $item->tahun }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 leading-snug">
                                        {{ $item->judul }}
                                    </h3>
                                    @if($item->sumber_dana)
                                        <p class="text-sm text-slate-500">
                                            Sumber Dana: <strong class="text-slate-800">{{ $item->sumber_dana }}</strong> @if($item->jumlah_dana) (Rp {{ number_format($item->jumlah_dana, 0, ',', '.') }}) @endif
                                        </p>
                                    @endif
                                    @if($item->anggota)
                                        <p class="text-xs text-slate-600">
                                            Anggota: <span class="italic text-slate-800 font-medium">{{ $item->anggota }}</span>
                                        </p>
                                    @endif
                                    @if($item->abstrak)
                                        <p class="text-sm text-slate-600 bg-slate-50 rounded-xl p-3 border border-slate-100 mt-3 line-clamp-3">
                                            {{ $item->abstrak }}
                                        </p>
                                    @endif
                                </div>
                                @if($item->link_publikasi)
                                    <div class="flex-shrink-0 w-full sm:w-auto">
                                        <a href="{{ $item->link_publikasi }}" target="_blank" rel="noopener noreferrer" 
                                           class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-5 py-2.5 text-xs font-bold text-blue-600 hover:text-white bg-blue-50 hover:bg-blue-600 rounded-xl transition-all">
                                            Lihat Publikasi
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $penelitian->links() }}
                </div>
            @endif
        </div>
 
        <!-- Tab Pengabdian -->
        <div x-show="activeTab === 'pengabdian'" x-transition style="display: none;">
            @if($pengabdian->isEmpty())
                <div class="text-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <h3 class="mt-4 text-base font-bold text-slate-700">Belum Ada Data Pengabdian</h3>
                    <p class="mt-2 text-sm text-slate-400">Dosen yang bersangkutan belum mengunggah riwayat pengabdian kepada masyarakat.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($pengabdian as $item)
                        <!-- Card Pengabdian -->
                        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md hover:border-blue-100 transition-all">
                            <div class="flex flex-wrap justify-between items-start gap-4">
                                <div class="space-y-2 flex-grow max-w-4xl">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->sebagai_ketua ? 'bg-indigo-50 text-indigo-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $item->sebagai_ketua ? 'Ketua Pelaksana' : 'Anggota' }}
                                        </span>
                                        <span class="text-xs text-slate-400 font-semibold">Tahun {{ $item->tahun }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 leading-snug">
                                        {{ $item->judul }}
                                    </h3>
                                    @if($item->sumber_dana)
                                        <p class="text-sm text-slate-500">
                                            Sumber Dana: <strong class="text-slate-800">{{ $item->sumber_dana }}</strong> @if($item->jumlah_dana) (Rp {{ number_format($item->jumlah_dana, 0, ',', '.') }}) @endif
                                        </p>
                                    @endif
                                    @if($item->anggota)
                                        <p class="text-xs text-slate-600">
                                            Anggota: <span class="italic text-slate-800 font-medium">{{ $item->anggota }}</span>
                                        </p>
                                    @endif
                                    @if($item->deskripsi)
                                        <p class="text-sm text-slate-600 bg-slate-50 rounded-xl p-3 border border-slate-100 mt-3 line-clamp-3">
                                            {{ $item->deskripsi }}
                                        </p>
                                    @endif
                                </div>
                                @if($item->link_publikasi)
                                    <div class="flex-shrink-0 w-full sm:w-auto">
                                        <a href="{{ $item->link_publikasi }}" target="_blank" rel="noopener noreferrer" 
                                           class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-5 py-2.5 text-xs font-bold text-indigo-600 hover:text-white bg-indigo-50 hover:bg-indigo-600 rounded-xl transition-all">
                                            Lihat Publikasi / Dokumentasi
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $pengabdian->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
