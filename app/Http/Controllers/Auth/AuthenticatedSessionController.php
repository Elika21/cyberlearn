<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Lakukan autentikasi kredensial (email & password)
        $request->authenticate();

        $user = Auth::user();
        
        // 2. Ambil target role dari parameter URL query (?role=admin/mentor/peserta)
        $targetRole = $request->query('role');

        // 3. JIKA login dilakukan lewat pintu khusus DAN role user tidak sesuai, MAKA TOLAK!
        if ($targetRole && $user->role !== $targetRole) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login?role=' . $targetRole)
                ->withErrors(['email' => 'Akun Anda tidak terdaftar sebagai ' . ucfirst($targetRole) . ' di pintu masuk ini.']);
        }

        // 4. Jika cocok atau login umum, loloskan dan buat ulang session
        $request->session()->regenerate();

        // Redirect ke dashboard masing-masing sesuai role
        return match ($user->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'mentor'  => redirect()->route('mentor.dashboard'),
            'peserta' => redirect()->route('peserta.dashboard'),
            default   => redirect()->route('no.role'),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}