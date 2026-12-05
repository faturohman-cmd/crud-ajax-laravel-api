<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function login(Request $request) {
        $cred =$request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);
        if (Auth::attempt($cred)) {$request->session()->regenerate();
            return redirect('/dashboard')->with('success', 'Login berhasil! Selamat datang, ' . Auth::user()->name);
        }
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request) {$val = $request->validate([ 'name' => 'required\vert{}min:3\vert{}max:100', 'email' => 'required\vert{}email\vert{}unique:users,email', 'password' => 'required\vert{}min:6\vert{}confirmed', 'role' => 'required\vert{}in:admin,mahasiswa', ]);$user = User::create([
            'name' => $val['name'],
            'email' => $val['email'],
            'password' => Hash::make($val['password']),
            'role' => $val['role'],
        ]);
        Auth::login($user);
        return redirect('/dashboard')->with('success', 'Registrasi berhasil dengan password terenkripsi!');
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}