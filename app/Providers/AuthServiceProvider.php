<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Policies\TrainingVideoPolicy;
use App\Models\TrainingVideo;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        TrainingVideo::class => TrainingVideoPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates for video management
        Gate::define('manage-videos', function ($user) {
            return $user->hasRole(['Admin', 'Super Admin']);
        });

        Gate::define('create-videos', function ($user) {
            return $user->hasRole(['Admin', 'Super Admin']);
        });

        Gate::define('edit-videos', function ($user) {
            return $user->hasRole(['Admin', 'Super Admin']);
        });

        Gate::define('delete-videos', function ($user) {
            return $user->hasRole(['Admin', 'Super Admin']);
        });
    }
}
