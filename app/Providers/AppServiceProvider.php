<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('layouts.app', function (ViewInstance $view): void {
            $user = auth()->user();

            $view->with('topbarNotifications', $user?->notifications()->latest()->limit(5)->get() ?? collect());
            $view->with('unreadNotificationCount', $user?->unreadNotifications()->count() ?? 0);
        });
    }
}
