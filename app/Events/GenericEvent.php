<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GenericEvent implements ShouldBroadcastNow
{
    use SerializesModels, Dispatchable;

    public $payload;

    protected $chanelAs;

    protected $chanelName;

    protected $isPrivate;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($chanelName, $chanelAs, $payload, $isPrivate=true)
    {
        $this->chanelAs = $chanelAs;
        $this->chanelName = $chanelName;
        $this->isPrivate = $isPrivate;
        $this->payload = $payload;
    }

    public function broadcastOn()
    {
        if($this->isPrivate){
            return new PrivateChannel($this->chanelName);
        }else {
            return new Channel($this->chanelName);
        }
    }

    public function broadcastAs()
    {
        return $this->chanelAs;
    }
}
