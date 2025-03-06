<?php
 
 namespace Modules\Firma\Events;

use App\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Modules\Firma\Models\Doc;
use Tymon\JWTAuth\Facades\JWTAuth;

 
class SignatureProcess implements ShouldBroadcastNow
{
    use SerializesModels, Dispatchable;
 
    public $user;

    public $token;

    private $eventName;
 
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(string $eventName, User $user, string $token = null)
    {
        $this->eventName = $eventName;
        $this->user = $user;
        $this->token = $token;
    }
 
    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('signature.'.$this->user->id);
    }

    public function broadcastAs()
    {
        return $this->eventName;
    }

    public function broadcastWith()
    {
        $data = [
            'user' => [
                'id' => $this->user->id,
                'fullanme' => $this->user->fullname,
            ],
        ];

        if($this->eventName == 'signature.ok') {
            $data['signed_docs'] = $this->getSignedDocs();
        }

        return $data;
    }


    public function getSignedDocs()
    {
        if (!$this->token) return [];
        $payload = JWTAuth::setToken($this->token)->getPayload();

        $metaDocs = collect($payload['meta']->docs);
        $docs = Doc::whereIn('IdDoc', $metaDocs->pluck('IdDoc'))->get();
        return $docs->map(function($doc) {
            return [
                'IdDoc' => $doc->IdDoc,
                'TipoReporte' => $doc->TipoReporte,
                'IdReporte' => $doc->IdReporte,
                'UpdatedAt' => $doc->UpdatedAt->timestamp,
            ];
        })->toArray();
    }

    // public function getDocs()
    // {
    //     if (!$this->token) return [];
    //     $payload = JWTAuth::setToken($this->token)->getPayload();
    //     return $payload['meta']->docs;
    // }
}