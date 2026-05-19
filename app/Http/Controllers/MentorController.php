<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan ini agar Auth terbaca jelas

class MentorController extends Controller
{
    public function dashboard()
    {
        // Gunakan Auth::id() agar ekstensi VS Code tidak bingung
        $totalMateri = Materi::where('user_id', Auth::id())->count();
        
        return view('mentor.dashboard', compact('totalMateri'));
    }
}