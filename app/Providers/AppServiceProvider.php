<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\CareerSeeker;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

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
        Paginator::useTailwind();
        Relation::enforceMorphMap([
            'user' => User::class,
            'seeker' => CareerSeeker::class,
            'company' => Company::class,
        ]);
        View::composer('components.layouts.master-layout', function ($view) {
            if (Auth::check()) {
                $unreadCount = Auth::user()
                    ->unreadNotifications()
                    ->count();
            } else {
                $unreadCount = 0;
            }

            $view->with('unreadCount', $unreadCount);
        });
    }
}
