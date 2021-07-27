<?php

namespace App\Http\Controllers\Laboratorio;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\OrdenLaboratorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function ResultadosPorAreaServicio(Request $request)
    {

        $condition = "e.IdAreaLaboratorio = $request->id_area ";
        if ($request->servicioId != "null") {
            $condition = $condition . "AND ol.IdServicio = $request->servicioId ";
        }
        if ($request->filtrarFechas == "true") {
            $fechaMenor = $request->fechaMenor;
            $fechaMayor = $request->fechaMayor;
            $condition = $condition . "AND (CAST(ol.FechaCreacion as date) BETWEEN '$fechaMenor' AND '$fechaMayor') ";
        }
        if ($request->filtarValue == "true") {
            $paramBusqueda = $request->parametro;
            $tipoBusqueda = $request->tipo;
            $estado = $request->estado;
            $condition = $condition . "and upper(" . $tipoBusqueda . ") like upper('%' +'" . $paramBusqueda . "' + '%')";
            switch ($estado) {
                case 'Ingresado':
                    $condition = $condition . " and Estado = 'Ingresado'";
                    break;
                case 'Procesando':
                    $condition = $condition . " and Estado = 'Procesando'";
                    break;
                case 'Completado':
                    $condition = $condition . " and Estado = 'Completado'";
                    break;
                case 'Incompleto':
                    $condition = $condition . " and Estado != 'Completado'";
                    break;

                default:
                    $condition = $condition . " ";
                    break;
            }
        }
        $ordenes = DB::table("OrdenesLaboratorio AS ol")
            ->join("Examenes AS e", "e.IdOrdenLaboratorio", "=", "ol.IdOrdenLaboratorio")
            ->join("Pruebas AS p", "e.IdExamen", "=", "p.IdExamen")
            ->leftJoin(DB::Raw("SIGH.dbo.Pacientes AS pac"), "ol.IdPaciente", "=", DB::Raw("pac.IdPaciente"))
            ->select(
                "ol.IdOrdenLaboratorio",
                "ol.FechaCreacion",
                "ol.IdPaciente",
                "ol.NroHistoriaClinica",
                "ol.NroDocumento",
                "ol.ApellidosNombres",
                "ol.DescripcionServicio as Servicio",
                "e.Descripcion AS Examen",
                "e.IdAreaLaboratorio AS IdArea",
                "p.Descripcion AS Prueba",
                "p.Resultado AS Resultado",
                DB::Raw("pac.Telefono")
            )
            ->orderByRaw("ol.FechaCreacion,ol.ApellidosNombres,e.Descripcion,p.Descripcion")
            ->whereRaw($condition)
            ->get();

        $ordenes = collect($ordenes);
        //dd($ordenes->toArray());
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(
            [
                'margin_top'   => 25,
                'margin_bottom' => 20,
                'margin_header'        => 5,
                'margin_footer'        => 5,
            ]
        );
        $pdf->loadHeaderView('pdf.laboratorio.reports.header');
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pdf->loadViewHeavy('pdf.laboratorio.reports.laboratorioInmunologia', compact('ordenes'));
        Auditoria::Registrar(Auth::user()->IdEmpleado, 'OrdenesLaboratorio', 'Genero_Reporte_Inmunologia', 0, json_encode($request->all()));

        return $pdf->stream('reporte de laboratorio por inmunologia.pdf');
    }
    public function lastEightWeekReport()
    {
        $registradas = DB::table("OrdenesLaboratorio AS OL")->select(
            DB::raw("COUNT(OL.FechaCreacion) AS Total,FORMAT(OL.FechaCreacion, 'dd/MM/yyyy') as Fecha,YEAR(OL.FechaCreacion) AS Ano ,MONTH(OL.FechaCreacion) AS NumMes,DATENAME(MONTH,OL.FechaCreacion) AS Mes,DATEPART( wk, OL.FechaCreacion) AS NumSemana, DATEPART(WEEKDAY,OL.FechaCreacion) AS NumDia, DATENAME(WEEKDAY,OL.FechaCreacion) AS Dia")
        )->whereRaw("OL.FechaCreacion >= DATEADD(WEEK, -8, GETDATE())")
            ->groupByRaw("FORMAT(OL.FechaCreacion, 'dd/MM/yyyy'), YEAR(OL.FechaCreacion), MONTH(OL.FechaCreacion), DATENAME(MONTH,OL.FechaCreacion),DATEPART( wk, OL.FechaCreacion),DATEPART(WEEKDAY,OL.FechaCreacion), DATENAME(WEEKDAY,OL.FechaCreacion)")
            ->orderByRaw("Ano,NumMes, NumSemana, NumDia")
            ->get();
        $completadas = DB::table("OrdenesLaboratorio AS OL")->select(
            DB::raw("COUNT(OL.FechaCreacion) AS Total,FORMAT(OL.FechaCreacion, 'dd/MM/yyyy') as Fecha,YEAR(OL.FechaCreacion) AS Ano ,MONTH(OL.FechaCreacion) AS NumMes,DATENAME(MONTH,OL.FechaCreacion) AS Mes,DATEPART( wk, OL.FechaCreacion) AS NumSemana, DATEPART(WEEKDAY,OL.FechaCreacion) AS NumDia, DATENAME(WEEKDAY,OL.FechaCreacion) AS Dia")
        )->whereRaw("OL.FechaCreacion >= DATEADD(WEEK, -8, GETDATE()) AND OL.Estado != 'Ingresado'")
            ->groupByRaw("FORMAT(OL.FechaCreacion, 'dd/MM/yyyy'), YEAR(OL.FechaCreacion), MONTH(OL.FechaCreacion), DATENAME(MONTH,OL.FechaCreacion),DATEPART( wk, OL.FechaCreacion),DATEPART(WEEKDAY,OL.FechaCreacion), DATENAME(WEEKDAY,OL.FechaCreacion)")
            ->orderByRaw("Ano,NumMes, NumSemana, NumDia")
            ->get();
        return ['status' => 200, 'msg' => 'OK', 'data' => compact('registradas', 'completadas')];
    }
    public function examenesByPaciente(Request $request)
    {
        $id_atencion = $request->id_atencion;
        $ordenes  = DB::table("OrdenesLaboratorio AS ol")
            ->select(
                "ol.IdOrdenLaboratorio",
                "ol.FechaCreacion",
                "ol.IdPaciente",
                "ol.NroHistoriaClinica",
                "ol.NroDocumento",
                "ol.ApellidosNombres",
                "ol.DescripcionServicio as Servicio",
                "e.Descripcion AS Examen",
                "e.IdAreaLaboratorio AS IdArea",
                "al.Nombre AS Area",
                "p.Descripcion AS Prueba",
                "p.Resultado AS Resultado",
                "pac.Telefono"
            )
            ->join("Examenes AS e", "e.IdOrdenLaboratorio", "=", "ol.IdOrdenLaboratorio")
            ->join("AreasLaboratorio AS al", "al.IdAreaLaboratorio", "=", "e.IdAreaLaboratorio")
            ->join("Pruebas AS p", "e.IdExamen", "=", "p.IdExamen")
            ->leftJoin(DB::Raw("SIGH.dbo.Pacientes AS pac"), "ol.IdPaciente", "=", DB::Raw("pac.IdPaciente"))
            ->where('ol.id_atencion', '=', $id_atencion)
            ->where('e.examen_id', '=', null)
            ->get();
        $ordenes = collect($ordenes);
        $ordenes = $ordenes->groupBy(['FechaCreacion'], true);
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass(
            [
                'margin_top'   => 25,
                'margin_bottom' => 20,
                'margin_header'        => 5,
                'margin_footer'        => 5,
            ]
        );
        $title = "REPORTE DE EXAMENES POR PACIENTE";
        $pdf->loadHeaderView('pdf.laboratorio.reports.headerWithoutTitle', compact("title"));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pdf->loadViewHeavy('pdf.laboratorio.reports.examenesByPaciente', compact('ordenes'));
        return $pdf->stream('reporte de laboratorio por inmunologia.pdf');
    }
}
