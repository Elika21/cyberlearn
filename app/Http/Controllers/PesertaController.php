<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\User;
use App\Models\QuizResult;
use Illuminate\Support\Facades\Auth;

class PesertaController extends Controller
{
    public function dashboard()
    {
        $materis = Materi::with([
                'user',
                'quizResults' => function ($query) {
                    $query->where('user_id', Auth::id())->latest();
                }
            ])
            ->latest()
            ->take(6)
            ->get();

        $totalMateri  = Materi::count();
        $totalMentor  = User::where('role', 'mentor')->count();
        $totalPeserta = User::where('role', 'peserta')->count();

        return view('peserta.dashboard', compact(
            'materis',
            'totalMateri',
            'totalMentor',
            'totalPeserta'
        ));
    }

    public function katalog()
    {
        $materis = Materi::with([
                'user',
                'quizResults' => function ($query) {
                    $query->where('user_id', Auth::id())->latest();
                }
            ])
            ->latest()
            ->get();

        return view('peserta.katalog', compact('materis'));
    }

    public function show(Materi $materi)
    {
        $result = QuizResult::where('user_id', Auth::id())
            ->where('materi_id', $materi->id)
            ->latest()
            ->first();

        return view('peserta.show', compact('materi', 'result'));
    }
}