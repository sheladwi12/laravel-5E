<?php

namespace App\Http\Controllers;

use App\Models\User; // Digunakan untuk berinteraksi dengan tabel 'users'
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Digunakan untuk mengenkripsi password
use Illuminate\Validation\Rules; // Digunakan untuk aturan validasi password

class RegisterController extends Controller
{
    /**
     * Tampilkan form pendaftaran (register).
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        // Memanggil view form registrasi yang sudah kita buat sebelumnya
        return view('auth.register');
    }

    /**
     * Tangani proses pendaftaran user baru.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Kita akan menggunakan 'username' (bisa nullable jika hanya fokus ke email)
            'username' => ['nullable', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            // Memastikan password sesuai dengan aturan default Laravel (minimal 8 karakter, dll.)
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Buat User Baru dan Simpan ke Database
        $user = User::create([
            'name' => $request->name,
            // Jika username tidak diisi, gunakan email sebagai fallback
            'username' => $request->username ?? $request->email, 
            'email' => $request->email,
            // PENTING: Password harus di-hash sebelum disimpan
            'password' => Hash::make($request->password), 
        ]);

        // 3. Login Otomatis
        // Otomatis login user setelah pendaftaran berhasil
        auth()->login($user);

        // 4. Redirect ke Dashboard
        // Arahkan user langsung ke halaman dashboard
        return redirect('/dashboard')->with('status', 'Pendaftaran berhasil! Anda sudah masuk.');
    }
}