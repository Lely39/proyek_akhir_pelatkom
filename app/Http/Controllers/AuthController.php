<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Mengatur login, pendaftaran, dan logout. */
class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        return view('auth.login', ['isAdmin' => $request->routeIs('admin.login')]);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        // Arahkan sesuai role
        return redirect()->route($request->user()->role === 'admin' ? 'admin.dashboard' : 'catalog');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        Auth::login(User::create($data)); // password otomatis di-hash oleh model
        $request->session()->regenerate();

        return redirect()->route('catalog')->with('success', 'Akun berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
