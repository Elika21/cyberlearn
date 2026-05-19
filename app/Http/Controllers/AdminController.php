<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUser   = User::count();
        $totalMentor = User::where('role', 'mentor')->count();
        $totalPeserta = User::where('role', 'peserta')->count();
        return view('admin.dashboard', compact('totalUser', 'totalMentor', 'totalPeserta'));
    }

    // ── USER CRUD ──────────────────────────────────────────
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,mentor,peserta',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,mentor,peserta',
        ]);

        $data = $request->only('name', 'email', 'role');
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui!');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }

    public function updateRole(Request $request, User $user)
    {
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role user berhasil diperbarui!');
    }

    // ── LAPORAN ────────────────────────────────────────────
    public function laporan()
    {
        $materis = Materi::with('user')->latest()->get();
        return view('admin.laporan', compact('materis'));
    }

    /**
     * Menampilkan detail materi untuk dipantau Admin (Read-Only / Tanpa Tombol Aksi)
     */
    public function showMateri(Materi $materi)
    {
        // Memuat relasi mentor pembuat materi
        $materi->load('user');
        
        return view('admin.show_materi', compact('materi'));
    }
}