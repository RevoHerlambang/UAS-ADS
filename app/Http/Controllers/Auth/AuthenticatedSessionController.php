<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller untuk autentikasi login / logout.
 * Menangani session dan redirect berdasarkan role.
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View|RedirectResponse
    {
        // Redirect jika sudah login
        if (Auth::check()) {
            return redirect()->route($this->getDashboardRoute());
        }

        return view('auth.login');
    }

    /**
     * Proses login: validasi kredensial dan redirect ke dashboard sesuai role.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // Cek apakah akun aktif
        if (! Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.',
            ])->onlyInput('email');
        }

        $route = $this->getDashboardRoute();

        return redirect()->intended(route($route))->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
    }

    /**
     * Proses logout dan hapus session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Tentukan route dashboard berdasarkan role pengguna.
     */
    private function getDashboardRoute(): string
    {
        $user = Auth::user();

        return match (true) {
            $user->hasRole('Administrator')     => 'admin.dashboard',
            $user->hasRole('Dokter')            => 'dokter.dashboard',
            $user->hasRole('Perawat')           => 'perawat.dashboard',
            $user->hasRole('Apoteker')          => 'apoteker.dashboard',
            $user->hasRole('Petugas Pelayanan') => 'petugas.dashboard',
            $user->hasRole('Pasien')            => 'pasien.dashboard',
            default                             => 'login',
        };
    }
}
