<?php

namespace App\Listeners\Laboratorio;

use App\Events\Laboratorio\NewOrdenEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NewOrdenEventListener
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
     * @param  NewOrdenEvent  $event
     * @return void
     */
    public function handle(NewOrdenEvent $event)
    {
        //
    }
}
