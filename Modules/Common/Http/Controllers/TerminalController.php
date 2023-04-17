<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class TerminalController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cmd' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // Conectarse al servidor SSH
        $conexion = ssh2_connect('192.168.81.23', 22);

        // Autenticarse en el servidor SSH
        ssh2_auth_password($conexion, 'root', '123456');

        // Ejecutar comandos en el servidor SSH
        // $stream = ssh2_exec($conexion, 'ls -la');
        $stream = ssh2_exec($conexion, $request->cmd);
        stream_set_blocking($stream, true);
        $x = stream_get_contents($stream);

        $data = explode("\n", trim($x));

        return response()->json(['data' => $data]);
    }
}
