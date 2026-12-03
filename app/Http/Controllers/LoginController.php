<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;

class LoginController extends Controller
{
    // MENAMPILKAN HALAMAN LOGIN
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        // VALIDASI INPUT
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // MENCARI USER BERDASARKAN USERNAME
        $user = User::where(
            'username',
            $credentials['username']
        )->first();

        // CEK USER DAN PASSWORD SHA-256
        if (
            !$user ||
            !hash_equals(
                (string) $user->password,
                hash('sha256', $credentials['password'])
            )
        ) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->onlyInput('username');
        }

        // MENGAMBIL ROLE MENGGUNAKAN ELOQUENT
        $roleData = Role::find($user->idrole);

        $role = strtolower(trim(
            $roleData?->nama_role ?? ''
        ));

        // MEMASTIKAN ROLE VALID
        if (!in_array($role, ['super admin', 'kasir'])) {
            return back()
                ->withErrors([
                    'username' => 'Role pengguna tidak dikenali.'
                ])
                ->onlyInput('username');
        }

        // LOGIN USER
        Auth::login($user);

        // MEMPERBARUI SESSION
        $request->session()->regenerate();

        // MENGARAHKAN KE DASHBOARD
        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang di Blush & Bloom!');
    }

    // PROSES LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
