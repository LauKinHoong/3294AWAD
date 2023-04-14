<?php

namespace App\Providers;

use App\Policies\ItemPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Item;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //Register the Item policy
        //Item::class => ItemPolicy::class,
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // define a member role
        Gate::define('isUser', function($user) {
            return $user->role == 'user';
        });
        // define an admin role
        Gate::define('isAdmin', function($user) {
            return $user->role == 'admin';
        });
        // define a super admin role
        Gate::define('isSuperAdmin', function($user) {
            return $user->role == 'super admin';
        });
        /*
        // define methods for admin
        Gate::define('update-item', [ItemPolicy::class, 'update']);
        Gate::define('delete-item', [ItemPolicy::class, 'delete']);
    */
    }
}
