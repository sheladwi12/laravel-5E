<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('dashboard', compact('mahasiswas'));
    }

    // Tambahkan create, store, edit, update, destroy sesuai kebutuhan
}
