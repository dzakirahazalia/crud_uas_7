<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\TempatKuliner;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect('/admin/dashboard');
        }

        return view('login');
    }

    // Memproses login admin menggunakan database users
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Mengambil data admin dari tabel users
        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        // Memeriksa username dan password
        if ($user && Hash::check($request->password, $user->password)) {

            $request->session()->regenerate();

            session([
                'admin_logged_in' => true,
                'admin_username' => $user->username,
                'admin_id' => $user->id,
            ]);

            return redirect('/admin/dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors([
                'login' => 'Username atau password salah!',
            ])
            ->withInput($request->only('username'));
    }

    // Menampilkan dashboard admin
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect('/login')
                ->withErrors([
                    'login' => 'Silakan login terlebih dahulu.'
                ]);
        }

        $totalTempatKuliner = TempatKuliner::count();

        return view('admin.dashboard', compact('totalTempatKuliner'));
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Berhasil logout!');
    }
}
