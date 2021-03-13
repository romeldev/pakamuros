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
            Log::crear('error-desconectado', $dato['dateTime'], null,json_encode($dato['log']) ,$dato['idEmpleado']);
        }
        return ['status' => 200, 'message' => 'Logs registrados con exito'];
    }
}
