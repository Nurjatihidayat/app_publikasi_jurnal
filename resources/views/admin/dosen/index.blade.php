@extends('layouts.admin')

@section('title', 'Data Dosen')

@section('dashboard_content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Manajemen Data Dosen</h1>
        <p class="text-slate-500 mt-1 text-sm">Kelola profil dosen, NIDN, NIP, dan afiliasi prodi.</p>
    </div>
    <div x-data="{ modalOpen: false }">
        <button @click="modalOpen = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-100 transition-all">
            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Dosen
        </button>

        <!-- Create Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="modalOpen" @click="modalOpen = false" class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

                <div x-show="modalOpen" class="relative inline-block w-full max-w-2xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-bold text-slate-800">Tambah Data Dosen</h3>
                        <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.dosen.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Akun Dosen</label>
                                <select name="user_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                    <option value="">-- Pilih Akun --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->nama }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-slate-500 mt-1">Hanya menampilkan akun dengan role Dosen yang belum memiliki profil.</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Program Studi</label>
                                <select name="prodi_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                    <option value="">-- Pilih Prodi --</option>
                                    @foreach($prodi as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">NIDN</label>
                                <input type="text" name="nidn" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Masukkan NIDN (opsional)">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">NIP</label>
                                <input type="text" name="nip" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Masukkan NIP (opsional)">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Google Scholar ID</label>
                                <input type="text" name="google_scholar_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Opsional">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">SINTA ID</label>
                                <input type="text" name="sinta_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none" placeholder="Opsional">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Profil</label>
                                <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="modalOpen = false" class="px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                            <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors focus:ring-4 focus:ring-blue-100">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 bg-slate-50 uppercase font-semibold border-b border-slate-100">
                <tr>
                    <th scope="col" class="px-6 py-4">Nama Dosen</th>
                    <th scope="col" class="px-6 py-4">NIDN / NIP</th>
                    <th scope="col" class="px-6 py-4">Program Studi</th>
                    <th scope="col" class="px-6 py-4">Publikasi</th>
                    <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($dosen as $d)
                    <tr class="hover:bg-slate-50/50 transition-colors" x-data="{ editModal: false }">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($d->foto)
                                    <img src="{{ Storage::url($d->foto) }}" alt="{{ $d->user->nama }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm border border-slate-200">
                                        {{ substr($d->user->nama, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $d->user->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $d->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            <div class="text-xs space-y-1">
                                <p><span class="font-semibold">NIDN:</span> {{ $d->nidn ?? '-' }}</p>
                                <p><span class="font-semibold">NIP:</span> {{ $d->nip ?? '-' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-medium text-xs">
                                {{ $d->programStudi->nama_prodi }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <span class="px-2 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-semibold" title="Total Penelitian">{{ $d->penelitian()->count() }} Penel</span>
                                <span class="px-2 py-1 rounded-md bg-pink-50 text-pink-700 text-xs font-semibold" title="Total Pengabdian">{{ $d->pengabdian()->count() }} Pengab</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button @click="editModal = true" class="inline-flex items-center justify-center p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            
                            <form action="{{ route('admin.dosen.destroy', $d) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dosen ini? (Akun user tidak akan terhapus)');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>

                            <!-- Edit Modal -->
                            <div x-show="editModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                    <div x-show="editModal" @click="editModal = false" class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

                                    <div x-show="editModal" class="relative inline-block w-full max-w-2xl p-6 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                                        <div class="flex items-center justify-between mb-5">
                                            <h3 class="text-lg font-bold text-slate-800">Edit Data Dosen: {{ $d->user->nama }}</h3>
                                            <button @click="editModal = false" type="button" class="text-slate-400 hover:text-slate-600 transition-colors">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>

                                        <form action="{{ route('admin.dosen.update', $d) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Program Studi</label>
                                                    <select name="prodi_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                        @foreach($prodi as $p)
                                                            <option value="{{ $p->id }}" {{ $d->prodi_id == $p->id ? 'selected' : '' }}>{{ $p->nama_prodi }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 mb-1">NIDN</label>
                                                    <input type="text" name="nidn" value="{{ $d->nidn }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 mb-1">NIP</label>
                                                    <input type="text" name="nip" value="{{ $d->nip }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Google Scholar ID</label>
                                                    <input type="text" name="google_scholar_id" value="{{ $d->google_scholar_id }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-700 mb-1">SINTA ID</label>
                                                    <input type="text" name="sinta_id" value="{{ $d->sinta_id }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Update Foto Profil</label>
                                                    <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all outline-none">
                                                    <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah foto profil saat ini.</p>
                                                </div>
                                            </div>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="editModal = false" class="px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                                                <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors focus:ring-4 focus:ring-blue-100">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                            <p class="font-medium text-slate-600">Belum ada profil dosen</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($dosen->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $dosen->links() }}
    </div>
    @endif
</div>
@endsection
