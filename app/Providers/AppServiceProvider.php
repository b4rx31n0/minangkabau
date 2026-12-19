<?php

namespace App\Providers;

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
        if ($this->app->runningInConsole()) {
            return;
        }

        $host = (string) request()->getHost();
        $forwardedProto = request()->header('X-Forwarded-Proto');

        if ($forwardedProto === 'https' || str_ends_with($host, '.loca.lt') || str_ends_with($host, '.ngrok-free.app')) {
            URL::forceScheme('https');
        }

        $appName = (string) config('app.name', 'ProtoDev');
        $parts = explode('.', $host);
        $sub = $parts[0] ?? '';
        $ignored = ['localhost', '127', '0', 'www'];
        if ($sub !== '' && !in_array($sub, $ignored, true) && !filter_var($host, FILTER_VALIDATE_IP)) {
            // use subdomain as app name when accessed via tunnel/custom domain
            $label = str_replace(['-', '_'], ' ', $sub);
            $label = trim($label);
            if ($label !== '') {
                $appName = mb_convert_case($label, MB_CASE_TITLE, 'UTF-8');
            }
        }

        \Illuminate\Support\Facades\View::share('appName', $appName);
    }
}
