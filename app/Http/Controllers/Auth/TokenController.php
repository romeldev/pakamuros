<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\TokenRequest;
use App\Models\Sanctum\PersonalAccessToken;
use Illuminate\Http\Request;
use App\User;

class TokenController extends Controller
{
    public function tokens()
    {
        $tokens = PersonalAccessToken::with('tokenable')->get()->transform(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'abilities' => implode(',', $item->abilities),
                'last_used_at' => dateFormat($item->last_used_at, 'm-d-Y H:i:s'),
                'created_at' => dateFormat($item->created_at, 'm-d-Y H:i:s'),
                'updated_at' => dateFormat($item->updated_at, 'm-d-Y H:i:s'),
                'user' => $item->tokenable->full_name,
            ];
        });


        return response()->json($tokens);
    }

    public function store(TokenRequest $request)
    {
        $abilities = isset($request->abilities) ? explode(',', strtoupper($request->name))  : ['*'];
        $token_name = strtoupper($request->name);
        $user = User::find($request->user_id);
        $token = $user->createToken($token_name, $abilities);
        return response()->json($token);
    }

    public function destroy(Request $request)
    {
        $token = PersonalAccessToken::find($request->id);
        $token->delete();
        return response()->json(['message' => 'Token eliminado']);
    }
}
