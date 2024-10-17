<?php

namespace Modules\Center\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'Modules\Center\Events\AtencionFinalizada' => [
            'Modules\Center\Listeners\SaveTramaJson',
            'Modules\Center\Listeners\SendTramaJson',
            // 'Modules\Center\Listeners\SaveTramaFhir',
            // 'Modules\Center\Listeners\SendTramaFhir',
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
