<?php

namespace Modules\Laboratorio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class PruebaController extends Controller
{
    public function getResultadosPrevios(Request $request)
    {
        $respuesta = '';
        $res =  DB::select("SET NOCOUNT ON; EXEC hgj_previously_result_in_prueba ?,?,?", [$request->IdPrueba, $request->clave_p, 2]);
        if (count($res) == 0) return compact('respuesta');
        $fecha = $res[0]->fecha ." ". $res[0]->time;
        $res = collect($res)->where('FechaCreacion','<',$fecha);
        foreach ($res as $key => $value) {
            if ($value->Resultado != '') {
                $respuesta .= "($value->Resultado) ";
            }
        }
        return compact('respuesta');
    }
}
