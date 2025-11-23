<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class DashboardController extends Controller
{
    // Tampilkan dashboard dengan tabel mahasiswa
    public function index()
    {
        // Ambil semua mahasiswa
        $mahasiswas = Mahasiswa::all();

        // Kirim ke view dashboard
        return view('dashboard', compact('mahasiswas'));
    }

    // Form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Simpan mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'jurusan' => 'required',
            'email' => 'required|email|unique:mahasiswas'
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    // Form edit mahasiswa
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Update mahasiswa
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,'.$mahasiswa->id,
            'nama' => 'required',
            'jurusan' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,'.$mahasiswa->id
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Mahasiswa berhasil diupdate.');
    }

    // Hapus mahasiswa
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('dashboard')->with('success', 'Mahasiswa berhasil dihapus.');
    }
}
