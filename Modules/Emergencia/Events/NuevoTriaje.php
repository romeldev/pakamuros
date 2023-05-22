<?php

namespace Modules\Emergencia\Events;

use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Emergencia\Models\Triaje;
use Illuminate\Broadcasting\PrivateChannel;

class NuevoTriaje  implements ShouldBroadcastNow
{
    use SerializesModels, Dispatchable;

    public $triaje;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Triaje $triaje)
    {
        $this->triaje = $triaje;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('laboratorio');
    }

    public function broadcastAs()
    {
        return 'nuevo-triaje';
    }
}
