<?php

namespace App\Http\Controllers\Laboratorio;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Examen;
use App\Models\OrdenLaboratorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function ResultadosPorAreaServicio(Request $request)
    {
        ini_set("pcre.backtrack_limit", "9999999");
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
            ->select(
                "ol.IdOrdenLaboratorio",
                "ol.FechaCreacion",
                DB::Raw("CONVERT(DATE, ol.FechaCreacion,105) AS fecha"),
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
            ->join("Examenes AS e", "e.IdOrdenLaboratorio", "=", "ol.IdOrdenLaboratorio")
            ->join("Pruebas AS p", "e.IdExamen", "=", "p.IdExamen")
            ->leftJoin(DB::Raw("SIGH.dbo.Pacientes AS pac"), "ol.IdPaciente", "=", DB::Raw("pac.IdPaciente"))
            ->orderByRaw("ol.FechaCreacion,ol.ApellidosNombres,e.Descripcion,p.Descripcion")
            ->whereRaw($condition)
            ->get();

        $ordenes = collect($ordenes);
        //$records = $ordenes->groupBy(['fecha', 'Servicio','NroHistoriaClinica','Examenes);
        //dd($records);
        $records = $ordenes->groupBy(['fecha']);
        $records = $records->mapWithKeys(function ($servicios, $fecha) {
            $servicios = collect($servicios)->groupBy('Servicio');

            $servicios = $servicios->mapWithKeys(function ($pacientes, $servicio) {
                $pacientes = collect($pacientes)->groupBy('NroHistoriaClinica');
                $pacientes = $pacientes->mapWithKeys(function ($Examenes, $nroHis) {
                    $record = $Examenes[0];
                    $Examenes = collect($Examenes)->map(function ($examen) {
                        return collect($examen)->only(['Examen', 'Prueba', 'Resultado'])->toArray();
                    })->groupBy('Examen')->toArray();
                    return [
                        $nroHis => [
                            'IdPaciente'       => $record->IdPaciente,
                            'NroDocumento'     => $record->NroDocumento,
                            'ApellidosNombres' => $record->ApellidosNombres,
                            'Telefono'         => $record->Telefono,
                            'Examenes'         => $Examenes
                        ]
                    ];
                });
                return [
                    $servicio => $pacientes
                ];
            });
            return [$fecha => $servicios];
        });
        //dd($records->toArray());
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
        $pdf->loadView('pdf.laboratorio.reports.laboratorioInmunologia', compact('records'));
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
    public function examenesByPacienteOLD(Request $request)
    {
        $id_atencion       = $request->id_atencion;
        $apellidos_nombres = $request->apellidos_nombres;
        $title = "REPORTE DE EXAMENES DEL PACIENTE";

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
            ->where('e.examen_id', '=', null);
        if ($id_atencion != null) {
            $ordenes = $ordenes->where('ol.id_atencion', '=', $id_atencion);
        }
        if ($apellidos_nombres != null) {
            $title =  $title . "$apellidos_nombres";
            $ordenes = $ordenes->where('ol.ApellidosNombres', 'like', "%$apellidos_nombres%");
        }
        $ordenes = $ordenes->get();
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
        $pdf->loadHeaderView('pdf.laboratorio.reports.headerWithoutTitle', compact("title"));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pdf->loadViewHeavy('pdf.laboratorio.reports.examenesByPaciente', compact('ordenes'));
        return $pdf->stream('reporte de laboratorio por inmunologia.pdf');
    }
    public function examenesByPaciente(Request $request)
    {

        $id_atencion       = $request->id_atencion;
        $apellidos_nombres = $request->apellidos_nombres;
        $title = "REPORTE DE EXAMENES DEL PACIENTE";

        $ordenes  = DB::table("OrdenesLaboratorio AS ol");
        if ($id_atencion != null) {
            $ordenes = $ordenes->where('ol.id_atencion', '=', $id_atencion);
        }
        if ($apellidos_nombres != null) {
            $title =  $title . "$apellidos_nombres";
            $ordenes = $ordenes->where('ol.ApellidosNombres', 'like', "%$apellidos_nombres%");
        }
        $id_ordenes = $ordenes->pluck("ol.IdOrdenLaboratorio");


        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        $pdf = new MPDFClass();
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        if (count($id_ordenes) == 0) {
            $pdf->getMpdf()
                ->writeHTML('<table  width="100%">
                                <tbody>
                                  <tr  width="100%">
                                    <td>No se encontraron registros con los parametros de busqueda</td>
                                  </tr>
                                </tbody>
                            </table>');
        }

        foreach ($id_ordenes as $key => $idOrden) {
            if ($key > 0) {
                $pdf->getMpdf()->WriteHTML('<pagebreak>');
            }
            $orden = OrdenLaboratorio::find($idOrden);
            $items =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['examen_id', '=', null], ['custom_view', '=', NULL]])
                ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                    $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                }])->get()->groupBy('areaLaboratorio.Nombre');

            $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden'));
            $pageBreaker = true;
            $cantSinPlantilla = count($items);
            if ($cantSinPlantilla > 0) {
                $pdf->loadView('pdf.laboratorio.exportarResultadoPorAreaMPDF', compact('orden', 'items'));
            }
            $items =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['examen_id', '=', null], ['custom_view', '!=', NULL]])
                ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                    $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                }])->get()->groupBy('areaLaboratorio.Nombre', true);

            $p_area = null;
            $num = 0;
            foreach ($items as $akey => $area) {
                foreach ($area as $plkey => $plantilla) {
                    if ($p_area === $akey) {
                        $num++;
                    } else {
                        $num = 0;
                    }
                    if ($p_area === null) {
                        $p_area = $akey;
                    } elseif ($p_area != $akey) {
                        $p_area = $akey;
                    }
                    if ($cantSinPlantilla === 0 || $plantilla->child) {
                        $pageBreaker = false;
                    } elseif (!$plantilla->child) {
                        $pageBreaker = true;
                    }
                    $pdf->addView('pdf.laboratorio.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'), [], $pageBreaker);
                }
            }
        }

        $pdf->stream();
    }
}
