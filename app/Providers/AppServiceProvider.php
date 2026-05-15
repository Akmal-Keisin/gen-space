<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Resources\Json\JsonResource;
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
        JsonResource::withoutWrapping();

        // Define morph map for polymorphic relations
        Relation::morphMap([
            'region' => 'App\Models\Region',
            'group' => 'App\Models\Group',
            'village' => 'App\Models\Village',
        ]);

        // Grant all permissions to admins with the "Super Admin" role
        Gate::before(function ($user, ?string $ability = null) {
            try {
                if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
                    return true;
                }
            } catch (\Throwable $e) {
                // If spatie isn't ready (eg: migrations pending), don't break the app
                return null;
            }

            return null;
        });
    }
}
