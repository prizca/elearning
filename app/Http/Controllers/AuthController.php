<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'level'    => 'required|string'
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'level'    => $request->level
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            switch ($user->level) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'guru':
                    return redirect()->route('guru.dashboard');
                case 'siswa':
                    return redirect()->route('siswa.dashboard');
                default:
                    Auth::logout();
                    return back()->with('error', 'Level tidak dikenali.');
            }
        }

        return back()->with('error', 'Username, password, atau level salah.');
    }

    // Proses logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
