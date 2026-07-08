@extends('layouts.dashboard')

@section('title', 'Tambah Pengabdian')

@section('dashboard_content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard.pengabdian.index') }}" class="p-2 bg-white border border-slate-100 rounded-xl text-slate-400 hover:text-slate-600 shadow-sm transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Pengabdian Baru</h1>
    </div>

    <form action="{{ route('dashboard.pengabdian.store') }}" method="POST" class="bg-white p-6 md:p-8 rounded-2xl border border-slate-100 shadow-sm">
        @csrf
        <div class="space-y-5">
            <div>
                <label for="judul" class="block text-sm font-bold text-slate-700 mb-1">Judul Kegiatan <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="judul" required value="{{ old('judul') }}"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all"
                    placeholder="Masukkan judul lengkap kegiatan pengabdian">
                @error('judul') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tahun" class="block text-sm font-bold text-slate-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun" id="tahun" required min="2000" max="{{ date('Y')+1 }}" value="{{ old('tahun', date('Y')) }}"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all">
                    @error('tahun') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="skema" class="block text-sm font-bold text-slate-700 mb-1">Skema <span class="text-red-500">*</span></label>
                    <select name="skema" id="skema" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all">
                        <option value="">-- Pilih Skema --</option>
                        <option value="Pemberdayaan Kemitraan Masyarakat" {{ old('skema') == 'Pemberdayaan Kemitraan Masyarakat' ? 'selected' : '' }}>Pemberdayaan Kemitraan Masyarakat</option>
                        <option value="Pemberdayaan Masyarakat Wilayah" {{ old('skema') == 'Pemberdayaan Masyarakat Wilayah' ? 'selected' : '' }}>Pemberdayaan Masyarakat Wilayah</option>
                        <option value="Pengabdian Unggulan Perguruan Tinggi" {{ old('skema') == 'Pengabdian Unggulan Perguruan Tinggi' ? 'selected' : '' }}>Pengabdian Unggulan Perguruan Tinggi</option>
                        <option value="KKN Tematik" {{ old('skema') == 'KKN Tematik' ? 'selected' : '' }}>KKN Tematik</option>
                        <option value="Mandiri" {{ old('skema') == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                        <option value="Lainnya" {{ old('skema') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('skema') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label for="lokasi" class="block text-sm font-bold text-slate-700 mb-1">Lokasi <span class="text-red-500">*</span></label>
                <input type="text" name="lokasi" id="lokasi" required value="{{ old('lokasi') }}"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all"
                    placeholder="Lokasi kegiatan">
                @error('lokasi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="ketua" class="block text-sm font-bold text-slate-700 mb-1">Ketua</label>
                    <input type="text" name="ketua" id="ketua" value="{{ old('ketua') }}" placeholder="Nama ketua"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all">
                    @error('ketua') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="anggota" class="block text-sm font-bold text-slate-700 mb-1">Anggota (Gunakan koma)</label>
                    <input type="text" name="anggota" id="anggota" value="{{ old('anggota') }}" placeholder="Daftar anggota"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all">
                    @error('anggota') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-bold text-slate-700 mb-1">Deskripsi Kegiatan <span class="text-red-500">*</span></label>
                <textarea name="deskripsi" id="deskripsi" rows="4" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label for="link_dokumentasi" class="block text-sm font-bold text-slate-700 mb-1">Link Dokumentasi</label>
                <input type="url" name="link_dokumentasi" id="link_dokumentasi" value="{{ old('link_dokumentasi') }}" placeholder="https://..."
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 text-sm transition-all">
                @error('link_dokumentasi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 pt-5 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('dashboard.pengabdian.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md transition-colors">
                Simpan Pengabdian
            </button>
        </div>
    </form>
</div>
@endsection
