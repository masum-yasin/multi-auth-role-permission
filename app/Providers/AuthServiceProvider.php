<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Auth\HybridUserProvider;


class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        

       $this->registerPolicies();

    // Gate::before(function ($user, $ability) {
    //     if (property_exists($user, 'is_admin') && in_array($user->is_admin, [1, 2])) {
    //         return true; // super admin & vendor admin: allow all
    //     }
    //     return null;
    // });

    $this->registerPolicies();

    Auth::provider('hybrid', function ($app, array $config) {
        return new HybridUserProvider();
    });
    }
}
