<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// use Illuminate\View\View;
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
        View::composer('layouts.app', function ($view) {
            $overdueAndToday = \App\Models\FollowUp::where('status', 'Tertunda')
                ->whereDate('scheduled_at', '<=', today())->count();
            $openComplaints = \App\Models\Complaint::whereIn('status', ['Terbuka', 'Dalam Proses'])->count();
            $view->with('urgentNotificationsCount', $overdueAndToday + $openComplaints);
        });
    }
}
