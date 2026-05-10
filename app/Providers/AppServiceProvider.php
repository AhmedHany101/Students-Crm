<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function ($view) {
            $admin = env('Admintype');
            $staff = env('Stafftype');
            
            // Use an associative array to pass multiple variables
            $view->with([
                'staff' => $staff,
                'admin' => $admin,
            ]);
        });
    }
}
