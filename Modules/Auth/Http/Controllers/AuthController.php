<?php

namespace Modules\Auth\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Http\Resources\AuthResource;
use Modules\Auth\Http\Resources\SystemResource;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('Usuario', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $token = $user->createToken('Personal Access Token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true]);
    }

    public function user(Request $request)
    {
        $user = $request->user();

        $user->load([
            'Roles2.Permisos',
            'Roles2.Reportes',
            'Roles2.BarItems.Grupo',
        ]);
        return new AuthResource($request->user());
    }

    public function system(Request $request)
    {
        return new SystemResource([]);
    }

    public function avatar($id)
    {
        $user = User::find($id);

        if($user && $user->Imagen) {
            $contents = base64_decode($user->Imagen);
            return response($contents)->header('Content-Type', 'image/png');
        }else {
            $path = public_path("img\avatar1.png");
            $file = file_get_contents($path);
            return response($file)->header('Content-Type', 'image/png');
        }
    }
}
