<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
{
    // Izin untuk melihat data (Admin dan Peserta)
    Gate::define('view-student', function (User $user) {
        return $user->role === 'admin' || $user->role === 'peserta';
    });

    // Izin untuk mengelola materi (Hanya Admin dan Mentor)
    Gate::define('manage-materi', function (User $user) {
        return in_array($user->role, ['admin', 'mentor']);
    });
}
}
