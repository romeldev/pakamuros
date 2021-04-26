<?php

namespace App\Http\Controllers\AnatomiaPatologica;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenAnatoPatologicaController extends Controller
{
    public function BuscarOrdenServicioPorFechas(Request $request)
    {
        $search = (object)$request->param;
        if ($search->filtrar_cpt) {
            $FechaInicio = $search->fecha_cpt_inicio;
            $FechaFin = $search->fecha_cpt_inicio;
            $lnUsandoFmovimiento = 0;
        }else{
            $FechaInicio = $search->fecha_movim_inicio;
            $FechaFin = $search->fecha_movim_fin;
            $lnUsandoFmovimiento = 1;
        }
        //3 = anatomia patologica
        $idPuntoCarga = 3;
        $Paciente = "";
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC FactOrdenServicioPorFechasLabPaciente ?,?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $Paciente, $lnUsandoFmovimiento]);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function BuscarOrdenServicioPorFechasComprobante(Request $request)
    {
        $search = (object)$request->param;
        if ($search->filtrar_cpt) {
            $FechaInicio = $search->fecha_cpt_inicio;
            $FechaFin = $search->fecha_cpt_inicio;
        }else{
            $FechaInicio = $search->fecha_movim_inicio;
            $FechaFin = $search->fecha_movim_fin;
        }
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC FacturacionServicioPagosPorFechasComprobante ?,?", [$FechaInicio, $FechaFin]);
        $resultado = collect($resultado);
        $resultado = $resultado->where('idPuntoCarga',3);
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
}
