<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    /**
     * Tampilkan form profil
     */
    public function index()
    {
        $user = Auth::user();
        $dosen = $user->dosen;
        $prodi = ProgramStudi::orderBy('nama_prodi')->get();
        return view('dashboard.profile', compact('user', 'dosen', 'prodi'));
    }

    /**
     * Simpan perubahan profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        $validatedUser = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
        ]);

        $validatedDosen = $request->validate([
            'prodi_id' => 'required|exists:program_studi,id',
            'nidn' => ['nullable', 'string', 'max:20', $dosen ? Rule::unique('dosen')->ignore($dosen->id) : 'unique:dosen'],
            'nip' => ['nullable', 'string', 'max:30', $dosen ? Rule::unique('dosen')->ignore($dosen->id) : 'unique:dosen'],
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'google_scholar_id' => 'nullable|string|max:100',
            'sinta_id' => 'nullable|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Enkripsi password jika diubah
        if (!empty($validatedUser['password'])) {
            $validatedUser['password'] = Hash::make($validatedUser['password']);
        } else {
            unset($validatedUser['password']);
        }
        $user->update($validatedUser);

        // Upload Foto jika ada
        if ($request->hasFile('foto')) {
            if ($dosen && $dosen->foto && Storage::disk('public')->exists($dosen->foto)) {
                Storage::disk('public')->delete($dosen->foto);
            }
            $validatedDosen['foto'] = $request->file('foto')->store('dosen_photos', 'public');
        }

        if ($dosen) {
            $dosen->update($validatedDosen);
        } else {
            $validatedDosen['user_id'] = $user->id;
            $user->dosen()->create($validatedDosen);
        }

        return redirect()->route('dashboard.profile')->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
