<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  // Menampilkan halaman login
  public function showLogin()
  {
    if (Auth::check()) {
      // return redirect()->route('dashboard');
      return redirect()->route('dashboard'); // Redirect ke dashboard jika sudah login
    }
    return view('auth.login');
  }

  // Proses login
  public function login(Request $request) {
    // 1. Validasi Input
    $credentials = $request->validate([
      'username' => 'required|string',
      'password' => 'required|string',
    ]);

    // 2. Cek kredensial + status akun aktif
    if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password'], 'is_active' => 1])) {
        
      // 3. Keamanan: Regenerate session agar ID session berubah
      $request->session()->regenerate();

      $this->alertSuccess('Selamat datang kembali, ' . Auth::user()->name);
      return redirect()->intended('dashboard');
    }

    // 4. Jika gagal
    return back()->withErrors([
      'login' => 'Username/Password salah atau akun Anda tidak aktif.',
    ])->withInput($request->only('username'));

  }

  // Proses logout
  public function logout(Request $request)
  {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken(); // Keamanan: Reset CSRF token

    return redirect()->route('login');
  }
}
