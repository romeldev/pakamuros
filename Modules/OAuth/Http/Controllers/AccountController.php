<?php

namespace Modules\OAuth\Http\Controllers;

use App\SIGH\Models\Common\Empleado;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\OAuth\Http\Resources\UserResource;

class AccountController extends Controller
{
    public function user(Request $request)
    {
        $data = new UserResource($request->user());
        return response()->json($data);
    }
}
