<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\SettingsService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class, function () {
            return new SettingsService();
        });
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Email over HTTPS for hosts that block SMTP (MAIL_MAILER=brevo).
        \Illuminate\Support\Facades\Mail::extend('brevo', fn (array $config) => new \App\Mail\Transport\BrevoTransport((string) ($config['key'] ?? '')));

        // English pages use clean URLs (no /en). Every route() / url() link goes through here, so /en/apps/carbon is written as /apps/carbon.
        // Signed links (page previews) keep their exact path, otherwise their signature would no longer match.
        \Illuminate\Support\Facades\URL::formatPathUsing(function (string $path, $route = null) {
            if ($path === '/en') {
                return '/';
            }
            if (str_starts_with($path, '/en/') && ! ($route && in_array('signed', $route->gatherMiddleware(), true))) {
                return substr($path, 3);
            }
            return $path;
        });

        // Share settings with all views
        View::composer('*', function ($view) {
            try {
                $settings = app(SettingsService::class)->all();
                $view->with('siteSettings', $settings);
            } catch (\Exception $e) {
                $view->with('siteSettings', []);
            }
        });
    }
}
