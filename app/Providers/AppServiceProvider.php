<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('access-admin-dashboard', fn (User $user): bool => $user->role === UserRole::Admin);
        Gate::define('access-student-dashboard', fn (User $user): bool => $user->role === UserRole::Student);
    }
}
