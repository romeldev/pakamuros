<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Models\OrdenLaboratorio;
use App\Models\Paciente;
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

    public function fixedad(Request $request)
    {
        $date = $request->date;
        $ordenes = OrdenLaboratorio::orderby('IdOrdenLaboratorio','DESC')->where('FechaCreacion','>',$date)->get();
        $ordenes->each(function ($item){
            if (isset($item->IdPaciente)) {
                $paciente = Paciente::find($item->IdPaciente);
                $item->Edad = $paciente->Edad->Edad ." ".$paciente->Edad->TipoEdad;
                $item->save();
            }
        });
        dd($ordenes);
        return response()->json("actualizado con exito");
    }
}
