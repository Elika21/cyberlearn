<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        // 1. KEAMANAN URL: Jika mencoba mengakses pendaftaran lewat pintu admin atau mentor, lempar error 403
        if ($request->query('role') === 'admin' || $request->query('role') === 'mentor') {
            abort(403, 'Pendaftaran mandiri untuk tingkat Administrator atau Mentor tidak diizinkan pada sistem ini.');
        }

        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 2. KEAMANAN REQUEST: Mencegah bypass form menggunakan tools API Injection (seperti Postman)
        if ($request->query('role') === 'admin' || $request->query('role') === 'mentor' || $request->role === 'admin' || $request->role === 'mentor') {
            abort(403, 'Pendaftaran mandiri untuk tingkat Administrator atau Mentor tidak diizinkan pada sistem ini.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Validasi input role dihapus karena kita kunci otomatis di bawah demi keamanan
        ]);

        // 3. FORCE ROLE: Di sini kita kunci secara mutlak, setiap pendaftar baru otomatis menjadi 'peserta'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'peserta', 
        ]);

        event(new Registered($user));

        // Tetap mempertahankan modifikasi kamu agar tidak langsung otomatis login setelah register
        return redirect('/login?role=peserta')->with('status', 'Registrasi berhasil! Silakan masuk menggunakan akun baru kamu.');
    }
}