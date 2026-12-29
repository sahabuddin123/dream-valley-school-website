<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Closure;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Define a simple gate for filemanager management.
        // This gate allows users with role 'superadmin' or 'admin'.
        Gate::define('manage-filemanager', function ($user) {
            // Prefer hasRole helper if available
            if (method_exists($user, 'hasRole')) {
                return $user->hasRole('superadmin') || $user->hasRole('admin');
            }

            // Fallback: check related role name(s)
            if (property_exists($user, 'role') && $user->role) {
                $name = Str::lower($user->role->name ?? '');
                return in_array($name, ['superadmin', 'admin']);
            }

            if (property_exists($user, 'roles') && is_iterable($user->roles)) {
                foreach ($user->roles as $r) {
                    $n = Str::lower($r->name ?? '');
                    if (in_array($n, ['superadmin', 'admin'])) return true;
                }
            }

            return false;
        });
    }
}
