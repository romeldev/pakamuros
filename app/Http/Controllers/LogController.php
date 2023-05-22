<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function storeDisconnected(Request $request)
    {
        $datos = $request->logs;
        foreach ($datos as $key => $dato) {
            Log::crear($dato['accion'], $dato['tabla'], $dato['id_referencia'],json_encode($dato['detalle']) ,$dato['id_empleado']);
        }
        return ['status' => 200, 'message' => 'Logs registrados con exito'];
    }
}
