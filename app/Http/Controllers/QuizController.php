<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // MENTOR: Lihat daftar soal kuis berdasarkan materi
    public function index(Materi $materi)
    {
    if ($materi->user_id !== auth()->id()) {
        abort(403);
    }

    $quizzes = $materi->quizzes()->latest()->get();

    $results = \App\Models\QuizResult::with('user')
        ->where('materi_id', $materi->id)
        ->latest()
        ->get();

    return view('mentor.quizzes.index', compact('materi', 'quizzes', 'results'));
    }

    // MENTOR: Form tambah soal
    public function create(Materi $materi)
    {
        return view('mentor.quizzes.create', compact('materi'));
    }

    // MENTOR: Simpan soal
    public function store(Request $request, Materi $materi)
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string'],
            'opsi_a' => ['required', 'string', 'max:255'],
            'opsi_b' => ['required', 'string', 'max:255'],
            'opsi_c' => ['required', 'string', 'max:255'],
            'opsi_d' => ['required', 'string', 'max:255'],
            'jawaban_benar' => ['required', 'in:A,B,C,D'],
        ]);

        $validated['materi_id'] = $materi->id;

        Quiz::create($validated);

        return redirect()
            ->route('mentor.quizzes.index', $materi->id)
            ->with('success', 'Soal kuis berhasil ditambahkan.');
    }

    // MENTOR: Hapus soal
    public function destroy(Materi $materi, Quiz $quiz)
    {
        if ($quiz->materi_id !== $materi->id) {
            abort(404);
        }

        $quiz->delete();

        return redirect()
            ->route('mentor.quizzes.index', $materi->id)
            ->with('success', 'Soal kuis berhasil dihapus.');
    }

    // PESERTA: Tampilkan kuis
    public function show(Materi $materi)
    {
        $quizzes = $materi->quizzes()->get();

        return view('peserta.quizzes.show', compact('materi', 'quizzes'));
    }

    // PESERTA: Submit jawaban
    public function submit(Request $request, Materi $materi)
    {
        $quizzes = $materi->quizzes()->get();

        if ($quizzes->isEmpty()) {
            return redirect()
                ->route('peserta.materi.show', $materi->id)
                ->with('error', 'Kuis untuk materi ini belum tersedia.');
        }

        $request->validate([
            'answers' => ['required', 'array'],
        ]);

        $jawabanBenar = 0;

        foreach ($quizzes as $quiz) {
            $jawabanPeserta = $request->input('answers.' . $quiz->id);

            if ($jawabanPeserta === $quiz->jawaban_benar) {
                $jawabanBenar++;
            }
        }

        $totalSoal = $quizzes->count();
        $nilai = round(($jawabanBenar / $totalSoal) * 100);

        $result = QuizResult::create([
            'user_id' => Auth::id(),
            'materi_id' => $materi->id,
            'total_soal' => $totalSoal,
            'jawaban_benar' => $jawabanBenar,
            'nilai' => $nilai,
            'dikerjakan_pada' => now(),
        ]);

        return redirect()->route('peserta.quiz.result', [
            'materi' => $materi->id,
            'result' => $result->id,
        ]);
    }

    // PESERTA: Lihat hasil kuis
    public function result(Materi $materi, QuizResult $result)
    {
        if ($result->user_id !== Auth::id() || $result->materi_id !== $materi->id) {
            abort(403);
        }

        return view('peserta.quizzes.result', compact('materi', 'result'));
    }
}