<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =========================
    // REGISTER
    // =========================
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'], // auto hashed
            'role' => null,
        ]);

        Auth::login($user);

        return redirect('/select-role');
    }

    // =========================
    // LOGIN
    // =========================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // ADMIN SPECIAL CASE
        if ($user->email === 'admin@kembara.com') {
            $user->update(['role' => User::ROLE_ADMIN]);
            return redirect('/admin/dashboard');
        }

        // REDIRECT BASED ON ROLE
        return match ($user->role) {
            User::ROLE_ADMIN => redirect('/admin/dashboard'),
            User::ROLE_PENGELOLA => redirect('/pengelola'),
            User::ROLE_WISATAWAN => redirect('/pengunjung'),
            default => redirect('/select-role'),
        };
    }

    // =========================
    // SELECT ROLE
    // =========================
    public function showSelectRole()
    {
        return view('auth.select-role');
    }

    public function selectRole(Request $request)
    {
        $data = $request->validate([
            'role' => [
                'required',
                'in:' . implode(',', [
                    User::ROLE_PENGELOLA,
                    User::ROLE_WISATAWAN,
                ]),
            ],
        ]);

        Auth::user()->update([
            'role' => $data['role'],
        ]);

        return $data['role'] === User::ROLE_PENGELOLA
            ? redirect('/pengelola')
            : redirect('/pengunjung');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}