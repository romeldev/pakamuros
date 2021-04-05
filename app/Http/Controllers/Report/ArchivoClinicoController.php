<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;

class ArchivoClinicoController extends Controller
{
    public function searchReport(Request $request)
    {
        $fechaMenor = $request->fechaMenor;
        $fechaMayor = $request->fechaMayor;
        $tiempoMenor = $request->tiempoMenor;
        $tiempoMayor = $request->tiempoMayor;
        $condition = "(CAST(c.Fecha as date) BETWEEN '$fechaMenor' AND '$fechaMayor')";
        if ($tiempoMenor != 'null' & $tiempoMayor!= 'null') {
            $condition = $condition." AND (c.HoraInicio BETWEEN '$tiempoMenor' AND '$tiempoMayor')";
        }
        $historias = DB::connection('sqlsrv_sigh')->table("Citas as c")
            ->join("Pacientes as p", "p.IdPaciente", "=", "c.IdPaciente")
            ->join("Servicios as s", "s.IdServicio", "=", "c.IdServicio")
            ->leftJoin("Medicos as m", "m.IdMedico", "=", "c.IdMedico")
            ->leftJoin("Empleados as e", "e.IdEmpleado", "=", "m.IdEmpleado")
            ->select(
                "c.Fecha",
                "c.HoraInicio",
                "p.NroHistoriaClinica",
                "p.ApellidoPaterno",
                "p.ApellidoMaterno",
                "p.PrimerNombre",
                "p.SegundoNombre",
                "p.Telefono",
                "s.Nombre as Servicio",
                DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres  AS Doctor")
            )
            ->orderByRaw("c.Fecha,s.Nombre,c.HoraInicio")
            ->whereRaw($condition)
            ->get();


        $pdf = PDF::loadView('report.hc.solicitadas', compact('historias'));

        return $pdf->stream(date('Y-m-d', strtotime($fechaMenor)) . " - " . date('Y-m-d', strtotime($fechaMayor)) . '.pdf');

    }
}
