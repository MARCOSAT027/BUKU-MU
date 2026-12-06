<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        if (session('login')) {
            return $this->redirectByRole(session('role'));
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        // role TIDAK diambil dari form, otomatis 'pengguna' (default di database)
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLoginForm()
    {
        if (session('login')) {
            return $this->redirectByRole(session('role'));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Ambil data user yang sedang login, simpan ke session
            $user = Auth::user();
            $request->session()->put([
                'login'     => true,
                'user_id'   => $user->id,
                'user_name' => $user->name,
                'role'      => $user->role,
            ]);

            return $this->redirectByRole($user->role)
                ->with('success', 'Yey..Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Admin -> halaman admin, selain itu -> halaman pengguna
    private function redirectByRole(?string $role)
    {
        return $role === 'admin'
            ? redirect()->route('admin.transaksi.index')
            : redirect()->route('dashboard');
    }
}