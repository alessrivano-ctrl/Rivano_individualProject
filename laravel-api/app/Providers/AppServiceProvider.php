<?php

namespace App\Providers;
use App\Models\Schedule;
use App\Policies\V1\SchedulePolicy;
use Illuminate\Support\Facades\Gate;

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
        // Schedule models are protected by SchedulePolicy
        Gate::policy(Schedule::class, SchedulePolicy::class);
    }
}
