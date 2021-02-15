<?php

namespace App\Listeners\Laboratorio;

use App\Events\Laboratorio\DeleteOrdenEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class DeleteOrdenEventListener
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
     * @param  DeleteOrdenEvent  $event
     * @return void
     */
    public function handle(DeleteOrdenEvent $event)
    {
        //
    }
}
