@extends('layouts.admin')

@section('title', 'Manajemen Pengabdian')

@section('dashboard_content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100 tracking-tight">Manajemen Pengabdian Masyarakat</h1>
        <p class="text-slate-500 mt-1 text-sm">Kelola data kegiatan pengabdian kepada masyarakat.</p>
    </div>
    <div x-data="{ modalOpen: false }">
        <button @click="modalOpen = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-100 transition-all">
            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Pengabdian
        </button>

        <!-- Create Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="modalOpen" @click="modalOpen = false" class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm"></div>

                <div x-show="modalOpen" class="relative inline-block w-full max-w-3xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-900 shadow-xl rounded-2xl" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Tambah Data Pengabdian</h3>
                        <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.pengabdian.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left max-h-[65vh] overflow-y-auto pr-1">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Dosen Pelaksana <span class="text-rose-500">*</span></label>
                                <select name="dosen_id" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                    <option value="">-- Pilih Dosen --</option>
                                    @foreach($dosen as $d)
                                        <option value="{{ $d->id }}">{{ $d->user->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Kegiatan <span class="text-rose-500">*</span></label>
                                <textarea name="judul" required rows="2" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none resize-none" placeholder="Judul kegiatan pengabdian..."></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Tahun <span class="text-rose-500">*</span></label>
                                <input type="number" name="tahun" required min="2000" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Skema <span class="text-rose-500">*</span></label>
                                <select name="skema" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                    <option value="">-- Pilih Skema --</option>
                                    <option value="Pemberdayaan Kemitraan Masyarakat">Pemberdayaan Kemitraan Masyarakat</option>
                                    <option value="Pemberdayaan Masyarakat Wilayah">Pemberdayaan Masyarakat Wilayah</option>
                                    <option value="Pengabdian Unggulan Perguruan Tinggi">Pengabdian Unggulan Perguruan Tinggi</option>
                                    <option value="KKN Tematik">KKN Tematik</option>
                                    <option value="Mandiri">Mandiri</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Lokasi <span class="text-rose-500">*</span></label>
                                <input type="text" name="lokasi" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Lokasi pelaksanaan">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Ketua</label>
                                <input type="text" name="ketua" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Nama ketua">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Anggota</label>
                                <input type="text" name="anggota" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Pisahkan dengan koma">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Kegiatan <span class="text-rose-500">*</span></label>
                                <textarea name="deskripsi" required rows="3" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none resize-none" placeholder="Deskripsi kegiatan pengabdian..."></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Link Dokumentasi</label>
                                <input type="url" name="link_dokumentasi" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="https://...">
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="modalOpen = false" class="px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                            <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors focus:ring-4 focus:ring-emerald-100">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-4 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium">
    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif

<!-- Filter Section -->
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden mb-6 p-4">
    <form action="{{ route('admin.pengabdian.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Filter Dosen</label>
            <select name="dosen_id" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                <option value="">Semua Dosen</option>
                @foreach($dosen as $d)
                    <option value="{{ $d->id }}" {{ request('dosen_id') == $d->id ? 'selected' : '' }}>{{ $d->user->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-32">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Tahun</label>
            <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-900 transition-colors">Filter</button>
            @if(request()->hasAny(['dosen_id', 'tahun']))
                <a href="{{ route('admin.pengabdian.index') }}" class="px-4 py-2 text-slate-500 text-sm font-semibold hover:text-slate-700 bg-slate-100 rounded-xl transition-colors">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 bg-slate-50 dark:bg-slate-800/50 uppercase font-semibold border-b border-slate-100 dark:border-slate-800">
                <tr>
                    <th scope="col" class="px-6 py-4">Dosen Pelaksana</th>
                    <th scope="col" class="px-6 py-4">Judul & Lokasi</th>
                    <th scope="col" class="px-6 py-4">Skema</th>
                    <th scope="col" class="px-6 py-4 text-center">Tahun</th>
                    <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($pengabdian as $p)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors" x-data="{ editModal: false }">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $p->dosen->user->nama }}</span>
                            @if($p->ketua)
                                <p class="text-xs text-slate-500">Ketua: {{ $p->ketua }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 max-w-sm">
                            <p class="font-semibold text-slate-800 dark:text-slate-200 line-clamp-2" title="{{ $p->judul }}">{{ $p->judul }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $p->lokasi }}
                            </p>
                            @if($p->link_dokumentasi)
                                <a href="{{ $p->link_dokumentasi }}" target="_blank" class="text-emerald-600 text-xs font-semibold hover:underline inline-flex items-center mt-1">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Lihat Dokumentasi
                                </a>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 font-medium text-xs">
                                {{ $p->skema }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-medium text-xs">
                                {{ $p->tahun }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-1">
                            <button @click="editModal = true" title="Edit" class="inline-flex items-center justify-center p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            
                            <form action="{{ route('admin.pengabdian.destroy', $p) }}" method="POST" class="inline-block"
                                  x-data
                                  @submit.prevent="Swal.fire({ title: 'Hapus Pengabdian?', text: 'Data tidak dapat dikembalikan.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonText: 'Batal', confirmButtonText: 'Ya, Hapus!' }).then(r => { if(r.isConfirmed) $el.submit() })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus" class="inline-flex items-center justify-center p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>

                            <!-- Edit Modal -->
                            <div x-show="editModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                    <div x-show="editModal" @click="editModal = false" class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm"></div>

                                    <div x-show="editModal" class="relative inline-block w-full max-w-3xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-slate-900 shadow-xl rounded-2xl" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">
                                        <div class="flex items-center justify-between mb-5">
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Edit Data Pengabdian</h3>
                                            <button @click="editModal = false" type="button" class="text-slate-400 hover:text-slate-600 transition-colors">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>

                                        <form action="{{ route('admin.pengabdian.update', $p) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left max-h-[65vh] overflow-y-auto pr-1">
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Dosen Pelaksana <span class="text-rose-500">*</span></label>
                                                    <select name="dosen_id" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                        @foreach($dosen as $d)
                                                            <option value="{{ $d->id }}" {{ $p->dosen_id == $d->id ? 'selected' : '' }}>{{ $d->user->nama }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Kegiatan <span class="text-rose-500">*</span></label>
                                                    <textarea name="judul" required rows="2" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none resize-none">{{ $p->judul }}</textarea>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Tahun <span class="text-rose-500">*</span></label>
                                                    <input type="number" name="tahun" value="{{ $p->tahun }}" required min="2000" max="{{ date('Y') + 1 }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Skema <span class="text-rose-500">*</span></label>
                                                    <select name="skema" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                        @foreach(['Pemberdayaan Kemitraan Masyarakat','Pemberdayaan Masyarakat Wilayah','Pengabdian Unggulan Perguruan Tinggi','KKN Tematik','Mandiri','Lainnya'] as $s)
                                                            <option value="{{ $s }}" {{ $p->skema == $s ? 'selected' : '' }}>{{ $s }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Lokasi <span class="text-rose-500">*</span></label>
                                                    <input type="text" name="lokasi" value="{{ $p->lokasi }}" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Ketua</label>
                                                    <input type="text" name="ketua" value="{{ $p->ketua }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Anggota</label>
                                                    <input type="text" name="anggota" value="{{ $p->anggota }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Kegiatan <span class="text-rose-500">*</span></label>
                                                    <textarea name="deskripsi" required rows="3" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none resize-none">{{ $p->deskripsi }}</textarea>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Link Dokumentasi</label>
                                                    <input type="url" name="link_dokumentasi" value="{{ $p->link_dokumentasi }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                            </div>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="editModal = false" class="px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                                                <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors focus:ring-4 focus:ring-emerald-100">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="font-medium text-slate-500">Belum ada data pengabdian</p>
                                <p class="text-xs text-slate-400">Tambahkan data menggunakan tombol di atas</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($pengabdian->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
        {{ $pengabdian->links() }}
    </div>
    @endif
</div>
@endsection
