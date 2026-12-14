<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use App\Models\WebsiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Paginator::defaultView('partials.pagination');

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(
                Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip())
            );
        });

        RateLimiter::for('contact', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        View::composer(['layouts.*', 'public.*', 'admin.*', 'auth.*'], function (\Illuminate\View\View $view): void {
            $siteSetting = null;
            $companyProfile = null;

            if (Schema::hasTable('website_settings')) {
                $siteSetting = WebsiteSetting::first();
            }

            if (Schema::hasTable('company_profiles')) {
                $companyProfile = CompanyProfile::first();
            }

            $view->with([
                'siteSetting' => $siteSetting,
                'sharedProfile' => $companyProfile,
            ]);
        });
    }
}
