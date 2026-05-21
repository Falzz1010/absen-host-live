<?php

namespace App\Providers;

use App\Database\Query\Grammars\CustomMySqlGrammar;
use App\Livewire\CustomDatabaseNotifications;
use Filament\Livewire\DatabaseNotifications;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            DatabaseNotifications::class,
            CustomDatabaseNotifications::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set default string length for older MySQL versions
        Schema::defaultStringLength(191);

        // Override Filament's database notification component to support older MySQL 5.1/MariaDB engines
        Livewire::component('database-notifications', CustomDatabaseNotifications::class);

        // Inject custom MySQL grammar to support older MySQL 5.1/MariaDB engines without native JSON functions
        if (app('db')->connection()->getDriverName() === 'mysql') {
            $connection = app('db')->connection();
            $connection->setQueryGrammar(new CustomMySqlGrammar($connection));
        }

        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        RateLimiter::for('login', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perMinute(5)->by(strtolower((string) $request->input('email'))),
            ];
        });

        // Prevent lazy loading in development to catch N+1 issues
        Model::preventLazyLoading(! app()->isProduction());
    }
}
