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
     * On the live site, give outgoing email a second route.
     *
     * The site is set to send through the mailbox's SMTP login. On shared
     * hosting that connection can fail from the web server itself even when
     * the login is correct (it did on the first deployment), and every form
     * notification was lost with it. So when the site is configured for
     * SMTP, mail is sent through a chain instead: SMTP first and, if that
     * throws, the server's own mail program (sendmail), which needs no login
     * and no network connection.
     *
     * Nothing changes on a developer's machine, or when MAIL_MAILER is set
     * to anything other than "smtp". Set MAIL_FALLBACK=false in .env to
     * switch it off.
     */
    private function useMailFallback(): void
    {
        if (
            !$this->app->environment('production')
            || config('mail.default') !== 'smtp'
            || !filter_var(env('MAIL_FALLBACK', true), FILTER_VALIDATE_BOOLEAN)
        ) {
            return;
        }

        config([
            'mail.mailers.sendmail.path'    => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -t -i'),
            'mail.mailers.failover.mailers' => ['smtp', 'sendmail'],
            'mail.default'                  => 'failover',
        ]);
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

        $this->useMailFallback();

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
