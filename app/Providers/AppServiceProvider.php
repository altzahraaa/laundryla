<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// 1. IMPORT Gate di sini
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
        // 2. DEFINISIKAN GATES UNTUK ROLE

        // Gate khusus Superadmin
        Gate::define('role-superadmin', function ($user) {
            return strtolower($user->role) === 'superadmin';
        });

        // Gate untuk Admin (Superadmin otomatis punya akses juga)
        Gate::define('role-admin', function ($user) {
            return in_array(strtolower($user->role), ['admin', 'superadmin']);
        });

        // Gate untuk Customer (Jika suatu saat butuh menu khusus customer saja)
        Gate::define('role-customer', function ($user) {
            return strtolower($user->role) === 'customer' || empty($user->role);
        });
    }
}
