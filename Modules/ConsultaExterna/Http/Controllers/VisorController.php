<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class VisorController extends Controller
{
    public function obtenerDatos()
    {
        // Hacer la solicitud GET a la API externa
        $token = session('token');
        $response = Http::withOptions(['verify' => false])
        ->withToken($token)
        ->post('https://dcenter.pakamuros.pe/api/interop/solicitudes', [
            'tipo_id' => '1',
            'pac_tipo_documento_id' => '1',
            'pac_numero_documento' => '27661301',
            'sol_tipo_documento_id' => 1,
            'sol_numero_documento' => '72918104',
            'sol_ipress_codigo' => '00007686',
            'sol_upss_codigo' => '222500',
            'sol_tiempo' => '10'
        ]);
    
        //$response = Http::get('https://dcenter.pakamuros.pe/api/interop/solicitudes',
    
    
        // Manejar posibles errores
        if ($response->successful()) {
            $datos = $response->json(); // Decodificar JSON a un arreglo
        } else {
            $datos = ['error' => 'Error al obtener datos de la API'];
        }
    
        // Retornar los datos como JSON para consumo en el frontend
        return response()->json($datos);
    }
}