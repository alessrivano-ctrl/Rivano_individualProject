<?php

namespace App\Providers;
use App\Models\Schedule;
use App\Policies\V1\SchedulePolicy;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Policies\V1\UserPolicy;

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
        // User models are protected by UserPolicy
        Gate::policy(User::class, UserPolicy::class);
    }
}
