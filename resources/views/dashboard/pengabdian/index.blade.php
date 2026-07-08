@extends('layouts.dashboard')

@section('title', 'Kelola Pengabdian Dosen')

@section('dashboard_content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pengabdian</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data seluruh kegiatan pengabdian masyarakat Anda di sini.</p>
        </div>
        <a href="{{ route('dashboard.pengabdian.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md transition-colors">
            + Tambah Pengabdian
        </a>
    </div>

    <!-- Content Table / Card List -->
    @if($pengabdian->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl border border-slate-100 shadow-sm">
            <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <h3 class="mt-4 text-base font-bold text-slate-700">Belum Ada Data Pengabdian</h3>
            <p class="mt-2 text-sm text-slate-400">Silakan tambahkan data pengabdian pertama Anda dengan tombol di atas.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-4.5 px-6">Tahun</th>
                            <th class="py-4.5 px-6">Judul Pengabdian</th>
                            <th class="py-4.5 px-6">Lokasi & Skema</th>
                            <th class="py-4.5 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                        @foreach($pengabdian as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors" x-data>
                                <td class="py-4 px-6 align-top whitespace-nowrap">
                                    <span class="block text-slate-900 font-bold">{{ $item->tahun }}</span>
                                </td>
                                <td class="py-4 px-6 align-top min-w-[280px]">
                                    <p class="text-slate-800 font-bold leading-snug line-clamp-2" title="{{ $item->judul }}">
                                        {{ $item->judul }}
                                    </p>
                                    @if($item->ketua)
                                    <span class="block text-xs text-slate-500 mt-1">
                                        Ketua: {{ $item->ketua }}
                                    </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 align-top">
                                    <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-800 uppercase tracking-wide">
                                        {{ $item->skema }}
                                    </span>
                                    <div class="text-xs mt-1 text-slate-600 line-clamp-2" title="{{ $item->lokasi }}">{{ $item->lokasi }}</div>
                                </td>
                                <td class="py-4 px-6 text-center align-top whitespace-nowrap">
                                    <div class="inline-flex gap-2">
                                        @if($item->link_dokumentasi)
                                        <a href="{{ $item->link_dokumentasi }}" target="_blank" rel="noopener noreferrer" class="p-2 text-slate-400 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-100 rounded-lg transition-colors" title="Lihat Dokumentasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                        @endif
                                        <a href="{{ route('dashboard.pengabdian.edit', $item->id) }}" class="p-2 text-slate-400 hover:text-amber-600 bg-slate-50 hover:bg-amber-50 border border-slate-100 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('dashboard.pengabdian.destroy', $item->id) }}" method="POST" class="inline" @submit.prevent="Swal.fire({ title: 'Hapus Pengabdian?', text: 'Data tidak dapat dikembalikan.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonText: 'Batal', confirmButtonText: 'Ya, Hapus!' }).then(r => { if(r.isConfirmed) $el.submit() })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-red-600 bg-slate-50 hover:bg-red-50 border border-slate-100 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">
            {{ $pengabdian->links() }}
        </div>
    @endif
</div>
@endsection
