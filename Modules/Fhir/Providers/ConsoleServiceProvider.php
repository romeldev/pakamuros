<?php

namespace Modules\Fhir\Providers;

use Illuminate\Support\ServiceProvider;

class ConsoleServiceProvider extends ServiceProvider
{
    protected $commands = [
        \Modules\Fhir\Console\SyncIps::class,
    ];

    public function register()
    {
        $this->commands($this->commands);
    }
}
