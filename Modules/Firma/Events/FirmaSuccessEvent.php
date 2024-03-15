<?php

namespace Modules\Firma\Events;

use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;

class FirmaSuccessEvent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;
    
    public $userId;

    public $message;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($userId, $message)
    {
        $this->userId = $userId;
        $this->message = $message;
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('private-channel.' . $this->userId);
    }

    public function broadcastAs()
    {
        return 'firma-success';
    }
}
