<?php

namespace App\Listeners\Laboratorio;

use App\Events\Laboratorio\OrdenEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class OrdenEventListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  OrdenEvent  $event
     * @return void
     */
    public function handle(OrdenEvent $event)
    {
        //
    }
}
