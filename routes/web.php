<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - CyberLearn Universitas Tadulako
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Route yang memerlukan Login
Route::middleware('auth')->group(function () {

    // Redirect berdasarkan role
    Route::get('/redirect', function () {
        $role = auth()->user()->role;

        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'mentor'  => redirect()->route('mentor.dashboard'),
            'peserta' => redirect()->route('peserta.dashboard'),
            default   => redirect()->route('no.role'),
        };
    })->name('redirect.role');

    // User belum punya role
    Route::get('/pending', function () {
        return view('auth.pending');
    })->name('no.role');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

            Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
            Route::get('/laporan/materi/{materi:slug}', [AdminController::class, 'showMateri'])->name('laporan.show');

            // User CRUD
            Route::get('/users', [AdminController::class, 'users'])->name('users.index');
            Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
            Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
            Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
            Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
            Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
            Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.updateRole');
        });

    /*
    |--------------------------------------------------------------------------
    | MENTOR
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:mentor'])
        ->prefix('mentor')
        ->name('mentor.')
        ->group(function () {

            Route::get('/dashboard', [MentorController::class, 'dashboard'])->name('dashboard');

            // CRUD Materi Mentor
            Route::resource('materi', MateriController::class);

            // Kuis Mentor
            Route::get('/materi/{materi}/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
            Route::get('/materi/{materi}/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
            Route::post('/materi/{materi}/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
            Route::delete('/materi/{materi}/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | PESERTA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:peserta'])
        ->prefix('peserta')
        ->name('peserta.')
        ->group(function () {

            Route::get('/dashboard', [PesertaController::class, 'dashboard'])->name('dashboard');

            Route::get('/materi', [PesertaController::class, 'katalog'])->name('materi');
            Route::get('/materi/{materi}', [PesertaController::class, 'show'])->name('materi.show');

            // Kuis Peserta
            Route::get('/materi/{materi}/quiz', [QuizController::class, 'show'])->name('quiz.show');
            Route::post('/materi/{materi}/quiz', [QuizController::class, 'submit'])->name('quiz.submit');
            Route::get('/materi/{materi}/quiz/result/{result}', [QuizController::class, 'result'])->name('quiz.result');
        });

});

require __DIR__.'/auth.php';