<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::with(['user', 'programStudi'])->orderBy('created_at', 'desc')->paginate(10);
        $users = User::where('role', 'dosen')->whereDoesntHave('dosen')->orderBy('name')->get();
        $prodi = ProgramStudi::orderBy('nama_prodi')->get();
        
        return view('admin.dosen.index', compact('dosen', 'users', 'prodi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:dosen,user_id',
            'prodi_id' => 'required|exists:program_studi,id',
            'nidn' => 'nullable|string|max:20|unique:dosen',
            'nip' => 'nullable|string|max:30|unique:dosen',
            'google_scholar_id' => 'nullable|string|max:100',
            'sinta_id' => 'nullable|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('dosen_photos', 'public');
        }

        Dosen::create($validated);

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil ditambahkan.');
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'prodi_id' => 'required|exists:program_studi,id',
            'nidn' => ['nullable', 'string', 'max:20', Rule::unique('dosen')->ignore($dosen->id)],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('dosen')->ignore($dosen->id)],
            'google_scholar_id' => 'nullable|string|max:100',
            'sinta_id' => 'nullable|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($dosen->foto && Storage::disk('public')->exists($dosen->foto)) {
                Storage::disk('public')->delete($dosen->foto);
            }
            $validated['foto'] = $request->file('foto')->store('dosen_photos', 'public');
        }

        $dosen->update($validated);

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->foto && Storage::disk('public')->exists($dosen->foto)) {
            Storage::disk('public')->delete($dosen->foto);
        }
        
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil dihapus.');
    }
}
