<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function select(Request $request)
    {
        $servicios = Servicio::orderBy('dTipoServicio', 'asc')->orderBy('DescripcionLarga', 'asc')
                    ->get();

        if (!$servicios->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultados' => $servicios];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'resultados' => $servicios];
        }
    }
}
