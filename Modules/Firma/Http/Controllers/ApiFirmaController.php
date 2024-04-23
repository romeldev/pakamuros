<?php

namespace Modules\Firma\Http\Controllers;

use App\SIGH\Models\Common\Empleado;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Http\Requests\OrdenFirmarRequest;
use Modules\Firma\Models\Config;
use Modules\Firma\Models\Documento;
use Tymon\JWTAuth\Facades\JWTAuth;

class ApiFirmaController extends Controller
{
    // Genera una orden de firmado
    public function ordenFirmar(OrdenFirmarRequest $request)
    {
        $user = Empleado::find($request->user_id);

        $id = "123456";

        if($request->firmamasiva)  {
            $config = Config::masiva($id, $request->config);
        }else {
            $config = Config::simple($id, $request->config);
        }

        $payload = [
            'docs' => $request->docs,
            'config' => $config,
        ];


        $token = JWTAuth::claims($payload)
            // ->fromUser($user)
            ;


        dd($token);

        return response()->json([
            'dataJson' => $config,
            'data' => Config::enconde($config),
        ]);
    }

    public function bajar(Request $request)
    {
        $doc = Documento::find(19);
        return $doc->content('inline');
    }
}
