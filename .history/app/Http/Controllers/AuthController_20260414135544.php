<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Menampilkan halaman login
        return view('auth.login');
    }

    public function showRegister()
    {
        // Menampilkan halaman register
        return view('auth.register');
    }

    public function login(Request $request)
    {
        // Validasi input login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 8 karakter!',
        ]);

        // Coba login menggunakan email & password
        if (Auth::attempt($request->only('email', 'password'))){

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Berhasil Login Sebagai Admin');
            }

            return redirect()->route('dashboard')
            ->with('success', 'Berhasil Login Sebagai User');
    }

        // Jika gagal login
        return back()->with('failed', 'Ups! Email atau password kamu salah 😅');
    }

    public function register(Request $request)
    {
        // Validasi input register
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8'
        ], [
            'name.required' => 'Nama wajib diisi!',
            'name.string' => 'Nama harus berupa string!',
            'name.max' => 'Nama maksimal 50 karakter!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah terdaftar!',
            'password.required' => 'Password wajib diisi!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
            'password.min' => 'Password minimal 8 karakter!'
        ]);

        // Simpan user baru (default role = user)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'user',
            'password' => bcrypt($request->password)
        ]);

        // Auto login setelah register
        Auth::login($user);

         return redirect()->route('dashboard')->with('success', 'Berhasil Mendaftar');
    }

    public function logout()
    {
        // Logout user
        Auth::logout();

        return redirect('/login')->with('success', 'Berhasil Logout');
    }
}