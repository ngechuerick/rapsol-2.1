<?php

namespace App\Providers;

use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        // Hosts usually terminate HTTPS in front of PHP, so the app sees
        // plain http and would write http:// links to its CSS and JS, which
        // browsers then block on an https page.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        /*
        | The navbar's Services dropdown is generated from the same array that
        | drives /services and /services/{slug}. Add a service in
        | ServicesController::allServices() and it appears in the nav
        | automatically, no view edits.
        |
        | To add another dropdown later: add a composer here that
        | shares a [label => url] list, then reuse the <x-nav-dropdown> markup
        | in the navbar.
        */
        View::composer('components.navbar', function ($view) {
            $navServices = collect(ServicesController::allServices())
                ->map(fn ($service) => [
                    'label' => $service['title'],
                    'short' => $service['short'] ?? '',
                    'url'   => route('services.show', $service['slug']),
                    'slug'  => $service['slug'],
                ])
                ->values()
                ->all();

            $view->with('navServices', $navServices);
        });
    }
}
