<?php

namespace App\Providers;
use App\Models\Sanctum\PersonalAccessToken;
use Carbon\Carbon;
use Laravel\Sanctum\Sanctum;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        if (app()->environment('local') && config('app.fake_now')) {
            Carbon::setTestNow(Carbon::parse(config('app.fake_now')));
        }
    }
}
