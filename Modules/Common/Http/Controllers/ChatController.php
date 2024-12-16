<?php

namespace Modules\Common\Http\Controllers;

use App\Events\GenericEvent;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Events\ChatEvent;

class ChatController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();

        $payload = [
            'message' => $request->message,
            'user_id' => $user->IdEmpleado,
            'user_name' => trim(explode(' ', $user->Nombres)[0]),
            'created_at' => now(),
        ];

        // event(new ChatEvent($payload));
        
        GenericEvent::dispatch('auth', 'chat-new-message', $payload);


        return response()->json($payload);
    }
}
