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

        /** Login dipisah: form admin hanya menerima admin, form user hanya menerima user. */
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        // Role ditentukan oleh form yang dipakai
        $role = $request->input('sebagai') === 'admin' ? 'admin' : 'user';

        // Email, password, dan role harus cocok dengan database
        if (!Auth::attempt($data + ['role' => $role])) {
            return back()->withErrors(['email' => 'Email, password, atau jenis akun salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->route($role === 'admin' ? 'admin.dashboard' : 'catalog');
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
