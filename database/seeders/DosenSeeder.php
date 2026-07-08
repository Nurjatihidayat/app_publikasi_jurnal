<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Penelitian;
use App\Models\Pengabdian;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Program Studi
        $prodi1 = ProgramStudi::create(['nama_prodi' => 'Informatika', 'fakultas' => 'Fakultas Ilmu Komputer']);
        $prodi2 = ProgramStudi::create(['nama_prodi' => 'Sistem Informasi', 'fakultas' => 'Fakultas Ilmu Komputer']);
        $prodi3 = ProgramStudi::create(['nama_prodi' => 'Teknologi Informasi', 'fakultas' => 'Fakultas Ilmu Komputer']);

        // 2. Admin User
        User::create([
            'nama' => 'Super Admin',
            'email' => 'admin@univ.ac.id',
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'role' => 'admin',
            'status' => true,
        ]);

        // 3. Dosen 1: Ahmad Subarjo
        $user1 = User::create([
            'nama' => 'Dr. Ahmad Subarjo, M.T.',
            'email' => 'ahmad@univ.ac.id',
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'role' => 'dosen',
            'status' => true,
        ]);

        $dosen1 = Dosen::create([
            'user_id' => $user1->id,
            'nama' => $user1->nama,
            'email' => $user1->email,
            'nidn' => '0412345601',
            'prodi_id' => $prodi1->id,
            'google_scholar_id' => 'eR7X_wIAAAAJ',
            'sinta_id' => '6012345',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Kota Raya',
        ]);

        Penelitian::create([
            'dosen_id' => $dosen1->id,
            'judul' => 'Penerapan Deep Learning Untuk Klasifikasi Kanker Kulit Menggunakan Convolutional Neural Network',
            'tahun' => 2024,
            'jenis_publikasi' => 'Jurnal Internasional Bereputasi',
            'nama_jurnal' => 'International Journal of Health Sciences',
            'penulis' => 'Ahmad Subarjo, Budi Hartono',
            'abstrak' => 'Penelitian ini membahas tentang pemanfaatan arsitektur CNN ResNet-50 untuk mengidentifikasi lesi kulit dengan akurasi hingga 94.5%. Hasil penelitian diharapkan dapat membantu diagnosa dini kanker kulit.',
            'kata_kunci' => 'Deep Learning, CNN, Kanker Kulit',
            'link_publikasi' => 'https://doi.org/10.1016/j.ijhs.2024.01',
        ]);

        Pengabdian::create([
            'dosen_id' => $dosen1->id,
            'judul' => 'Peningkatan Keterampilan Coding Siswa SMK 1 Kota Raya Melalui Pelatihan Framework Laravel 11',
            'tahun' => 2024,
            'lokasi' => 'SMK Negeri 1 Kota Raya',
            'skema' => 'Pemberdayaan Kemitraan Masyarakat',
            'ketua' => 'Ahmad Subarjo',
            'anggota' => 'Budi Hartono',
            'deskripsi' => 'Pengabdian berupa workshop 3 hari pembuatan web CRUD menggunakan Laravel, bertujuan mempersiapkan siswa untuk sertifikasi industri.',
            'link_dokumentasi' => 'https://smkn1kotaraya.sch.id/kegiatan-pelatihan-laravel',
        ]);


        // 4. Dosen 2: Budi Hartono
        $user2 = User::create([
            'nama' => 'Prof. Budi Hartono, Ph.D.',
            'email' => 'budi@univ.ac.id',
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'role' => 'dosen',
            'status' => true,
        ]);

        $dosen2 = Dosen::create([
            'user_id' => $user2->id,
            'nama' => $user2->nama,
            'email' => $user2->email,
            'nidn' => '0412345602',
            'prodi_id' => $prodi2->id,
            'google_scholar_id' => 'YsQhCg0AAAAJ',
            'sinta_id' => '6012346',
            'no_hp' => '082345678901',
            'alamat' => 'Jl. Pahlawan No. 2, Kota Raya',
        ]);

        Penelitian::create([
            'dosen_id' => $dosen2->id,
            'judul' => 'Audit Tata Kelola Keamanan Informasi Instansi Pemerintah Daerah Berbasis ISO 27001',
            'tahun' => 2023,
            'jenis_publikasi' => 'Jurnal Internasional Bereputasi',
            'nama_jurnal' => 'Journal of Information Security Research',
            'penulis' => 'Budi Hartono',
            'abstrak' => 'Melakukan asesmen keamanan sistem informasi dan memberikan usulan framework tata kelola keamanan yang efisien.',
            'kata_kunci' => 'Audit, Keamanan Informasi, ISO 27001',
            'link_publikasi' => 'https://scholar.google.com/citations?user=YsQhCg0AAAAJ',
        ]);

        Pengabdian::create([
            'dosen_id' => $dosen2->id,
            'judul' => 'Sosialisasi Keamanan Transaksi Digital (Cyber Security) Untuk Pelaku UMKM Desa Makmur',
            'tahun' => 2023,
            'lokasi' => 'Balai Desa Makmur',
            'skema' => 'Pemberdayaan Masyarakat Wilayah',
            'ketua' => 'Budi Hartono',
            'anggota' => 'Ahmad Subarjo',
            'deskripsi' => 'Mengedukasi pemilik toko kelontong dan industri kreatif lokal tentang perlindungan akun e-commerce dan deteksi penipuan online.',
            'link_dokumentasi' => 'https://desamakmur.go.id/sosialisasi-umkm-cyber-security',
        ]);
    }
}
