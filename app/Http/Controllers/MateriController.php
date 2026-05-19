<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::where('user_id', Auth::id())->latest()->get();

        return view('mentor.materi.index', compact('materis'));
    }

    public function create()
    {
        return view('mentor.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'konten' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
            'video_url' => ['nullable', 'url'],
        ]);

        $pathModul = null;

        if ($request->hasFile('konten')) {
            $file = $request->file('konten');

            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

            $pathModul = $file->storeAs('modul', $fileName, 'public');
        }

        Materi::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . time(),
            'deskripsi' => $request->deskripsi,
            'konten' => $pathModul,
            'video_url' => $request->video_url,
        ]);

        return redirect()
            ->route('mentor.materi.index')
            ->with('success', 'Materi dan modul berhasil dipublikasikan!');
    }

    public function show(Materi $materi)
    {
        return view('mentor.materi.show', compact('materi'));
    }

    public function edit(Materi $materi)
    {
        if ($materi->user_id !== Auth::id()) {
            abort(403);
        }

        return view('mentor.materi.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
    if ($materi->user_id !== Auth::id()) {
        abort(403);
    }

    $request->validate([
        'judul' => ['required', 'string', 'max:255'],
        'deskripsi' => ['required', 'string'],
        'konten' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
        'video_url' => ['nullable', 'url'],
    ]);

    $pathModul = $materi->konten;

    if ($request->hasFile('konten')) {
    if ($materi->konten) {
        Storage::disk('public')->delete($materi->konten);
    }

    $file = $request->file('konten');

    $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

    $pathModul = $file->storeAs('modul', $fileName, 'public');
}

    $materi->update([
        'judul' => $request->judul,
        'slug' => Str::slug($request->judul) . '-' . $materi->id,
        'deskripsi' => $request->deskripsi,
        'konten' => $pathModul,
        'video_url' => $request->video_url,
    ]);

    return redirect()
        ->route('mentor.materi.index')
        ->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy(Materi $materi)
    {
        if ($materi->user_id !== Auth::id()) {
            abort(403);
        }

        if ($materi->konten) {
            Storage::disk('public')->delete($materi->konten);
        }

        $materi->delete();

        return redirect()
            ->route('mentor.materi.index')
            ->with('success', 'Materi telah dihapus!');
    }
}