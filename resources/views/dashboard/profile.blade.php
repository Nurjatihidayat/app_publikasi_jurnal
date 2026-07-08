@extends('layouts.dashboard')

@section('title', 'Kelola Profil Dosen')

@section('dashboard_content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-6">
            Kelola Profil Anda
        </h1>

        <form action="{{ route('dashboard.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Foto Profil -->
            <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-slate-100">
                <div class="flex-shrink-0">
                    @if($dosen && $dosen->foto)
                        <img src="{{ Storage::url($dosen->foto) }}" alt="{{ $user->nama }}" class="w-24 h-24 rounded-2xl object-cover border border-slate-200 shadow-sm">
                    @else
                        <div class="w-24 h-24 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="flex-grow text-center sm:text-left space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Foto Profil (Opsional)</label>
                    <input type="file" name="foto" id="foto" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors">
                    <p class="text-xs text-slate-400">Hanya file JPG, JPEG, atau PNG dengan ukuran maksimal 2MB.</p>
                </div>
            </div>

            <!-- Identitas Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Nama Lengkap -->
                <div class="sm:col-span-2">
                    <label for="nama" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email Login</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                </div>

                <!-- NIDN -->
                <div>
                    <label for="nidn" class="block text-sm font-semibold text-slate-700">NIDN (Opsional)</label>
                    <input type="text" name="nidn" id="nidn" value="{{ old('nidn', $dosen ? $dosen->nidn : '') }}" 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                </div>

                <!-- NIP -->
                <div>
                    <label for="nip" class="block text-sm font-semibold text-slate-700">NIP (Opsional)</label>
                    <input type="text" name="nip" id="nip" value="{{ old('nip', $dosen ? $dosen->nip : '') }}" 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                </div>

                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block text-sm font-semibold text-slate-700">No. HP (Opsional)</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $dosen ? $dosen->no_hp : '') }}" 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                </div>

                <!-- Program Studi -->
                <div class="sm:col-span-2">
                    <label for="prodi_id" class="block text-sm font-semibold text-slate-700">Program Studi</label>
                    <select name="prodi_id" id="prodi_id" required class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach($prodi as $p)
                            <option value="{{ $p->id }}" {{ (old('prodi_id', $dosen ? $dosen->prodi_id : '') == $p->id) ? 'selected' : '' }}>
                                {{ $p->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Alamat -->
                <div class="sm:col-span-2">
                    <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3" class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">{{ old('alamat', $dosen ? $dosen->alamat : '') }}</textarea>
                </div>
            </div>

            <!-- Integrasi ID Akademik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <!-- Google Scholar ID -->
                <div>
                    <label for="google_scholar_id" class="block text-sm font-semibold text-slate-700">Google Scholar ID</label>
                    <input type="text" name="google_scholar_id" id="google_scholar_id" value="{{ old('google_scholar_id', $dosen ? $dosen->google_scholar_id : '') }}" 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all" placeholder="contoh: eR7X_wIAAAAJ">
                </div>

                <!-- SINTA ID -->
                <div>
                    <label for="sinta_id" class="block text-sm font-semibold text-slate-700">SINTA ID</label>
                    <input type="text" name="sinta_id" id="sinta_id" value="{{ old('sinta_id', $dosen ? $dosen->sinta_id : '') }}" 
                           class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all" placeholder="contoh: 6012345">
                </div>
            </div>

            <!-- Penggantian Password -->
            <div class="pt-4 border-t border-slate-100">
                <span class="block text-sm font-bold text-slate-800 mb-4">Ganti Password (Kosongkan jika tidak ingin mengubah)</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Password Baru -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password Baru</label>
                        <input type="password" name="password" id="password" 
                               class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" 
                               class="mt-1 block w-full px-4 py-3 border border-slate-200 focus:ring-blue-500 focus:border-blue-500 rounded-xl text-sm transition-all">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-6 border-t border-slate-100">
                <button type="submit" class="px-6 py-3 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
