<?php

namespace Modules\Fhir\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        \Modules\Fhir\Events\PacienteCuded::class => [
            \Modules\Fhir\Listeners\GeneratePatient::class,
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

        // \Modules\Common\Models\Empleado::observe(\Modules\Fhir\Observers\EmpleadoObserver::class);
        // \App\SIGH\Models\Common\Paciente::observe(\Modules\Fhir\Observers\PacienteObserver::class);
    }

    // public function shouldDiscoverEvents()
    // {
    //     return true;
    // }

    // protected function discoverEventsWithin()
    // {
    //     return [
    //         $this->app->path('Modules\Fhir\Listeners'),
    //     ];
    // }
}
