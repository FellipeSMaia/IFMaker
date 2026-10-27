
<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\User;
use App\Models\Item;
use App\Observers\ItemObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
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
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Item::observe(ItemObserver::class);
        Route::aliasMiddleware('admin', EnsureUserIsAdmin::class);
        \Livewire\Livewire::component(
            'eventos-conquista',
            \App\Livewire\Eventos\Conquista::class
        );

        Gate::define('manage-monitors', function ($user) {
            if (! $user instanceof User) {
                return false;
            }

            if (method_exists($user, 'isAdmin')) {
                return (bool) $user->isAdmin();
            }

            return ($user->role ?? 'admin') === 'admin';
        });
    }
}
