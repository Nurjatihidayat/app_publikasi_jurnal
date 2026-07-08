@extends('layouts.dashboard')

@section('title', 'Tambah Penelitian')

@section('dashboard_content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard.penelitian.index') }}" class="p-2 bg-white border border-slate-100 rounded-xl text-slate-400 hover:text-slate-600 shadow-sm transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Penelitian Baru</h1>
    </div>

    <form action="{{ route('dashboard.penelitian.store') }}" method="POST" class="bg-white p-6 md:p-8 rounded-2xl border border-slate-100 shadow-sm">
        @csrf
        <div class="space-y-5">
            <div>
                <label for="judul" class="block text-sm font-bold text-slate-700 mb-1">Judul Penelitian <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="judul" required value="{{ old('judul') }}"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all"
                    placeholder="Masukkan judul lengkap penelitian">
                @error('judul') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tahun" class="block text-sm font-bold text-slate-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun" id="tahun" required min="2000" max="{{ date('Y')+1 }}" value="{{ old('tahun', date('Y')) }}"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">
                    @error('tahun') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="jenis_publikasi" class="block text-sm font-bold text-slate-700 mb-1">Jenis Publikasi <span class="text-red-500">*</span></label>
                    <select name="jenis_publikasi" id="jenis_publikasi" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">
                        <option value="">-- Pilih Jenis Publikasi --</option>
                        <option value="Jurnal Internasional Bereputasi" {{ old('jenis_publikasi') == 'Jurnal Internasional Bereputasi' ? 'selected' : '' }}>Jurnal Internasional Bereputasi</option>
                        <option value="Jurnal Internasional" {{ old('jenis_publikasi') == 'Jurnal Internasional' ? 'selected' : '' }}>Jurnal Internasional</option>
                        <option value="Jurnal Nasional Terakreditasi" {{ old('jenis_publikasi') == 'Jurnal Nasional Terakreditasi' ? 'selected' : '' }}>Jurnal Nasional Terakreditasi</option>
                        <option value="Jurnal Nasional" {{ old('jenis_publikasi') == 'Jurnal Nasional' ? 'selected' : '' }}>Jurnal Nasional</option>
                        <option value="Prosiding Internasional" {{ old('jenis_publikasi') == 'Prosiding Internasional' ? 'selected' : '' }}>Prosiding Internasional</option>
                        <option value="Prosiding Nasional" {{ old('jenis_publikasi') == 'Prosiding Nasional' ? 'selected' : '' }}>Prosiding Nasional</option>
                        <option value="Buku" {{ old('jenis_publikasi') == 'Buku' ? 'selected' : '' }}>Buku</option>
                        <option value="Lainnya" {{ old('jenis_publikasi') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('jenis_publikasi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label for="nama_jurnal" class="block text-sm font-bold text-slate-700 mb-1">Nama Jurnal / Penerbit <span class="text-red-500">*</span></label>
                <input type="text" name="nama_jurnal" id="nama_jurnal" required value="{{ old('nama_jurnal') }}"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">
                @error('nama_jurnal') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="penulis" class="block text-sm font-bold text-slate-700 mb-1">Penulis (Gunakan koma untuk pemisah) <span class="text-red-500">*</span></label>
                <input type="text" name="penulis" id="penulis" required value="{{ old('penulis') }}"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">
                @error('penulis') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="abstrak" class="block text-sm font-bold text-slate-700 mb-1">Abstrak</label>
                <textarea name="abstrak" id="abstrak" rows="4"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">{{ old('abstrak') }}</textarea>
                @error('abstrak') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="kata_kunci" class="block text-sm font-bold text-slate-700 mb-1">Kata Kunci</label>
                    <input type="text" name="kata_kunci" id="kata_kunci" value="{{ old('kata_kunci') }}" placeholder="Pisahkan dengan koma"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">
                    @error('kata_kunci') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="link_publikasi" class="block text-sm font-bold text-slate-700 mb-1">Link URL Publikasi</label>
                    <input type="url" name="link_publikasi" id="link_publikasi" value="{{ old('link_publikasi') }}" placeholder="https://..."
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm transition-all">
                    @error('link_publikasi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="mt-8 pt-5 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('dashboard.penelitian.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition-colors">
                Simpan Penelitian
            </button>
        </div>
    </form>
</div>
@endsection
