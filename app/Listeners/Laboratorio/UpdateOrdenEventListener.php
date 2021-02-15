<?php

namespace App\Listeners\Laboratorio;

use App\Events\Laboratorio\UpdateOrdenEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateOrdenEventListener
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
     * @param  UpdateOrdenEvent  $event
     * @return void
     */
    public function handle(UpdateOrdenEvent $event)
    {
        //
    }
}
