<?php

namespace App\Http\Controllers\Laboratorio;

use App\Classes\MPDFClass;
use App\Exports\Laboratorio\ConsolidadoMensualPacienteExport;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Examen;
use App\Models\OrdenLaboratorio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    const nElementosPagina = 9;
    public function filtroExamenesporPaciente(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::nElementosPagina;


        $atenciones = DB::table("OrdenesLaboratorio as ol")
            ->select(
                'ol.IdPaciente',
                'ol.NroHistoriaClinica',
                'ol.NroDocumento',
                'ol.ApellidosNombres',
                'ol.DescripcionServicio AS Servicio',
                'ol.id_atencion as IdAtencion',
                DB::raw("ol.Estado"),
                DB::raw('CAST(ol.FechaCreacion as date) AS Fecha')
            )
            ->groupByRaw("ol.IdPaciente,ol.NroHistoriaClinica,ol.NroDocumento,ol.
            ApellidosNombres,ol.DescripcionServicio,ol.id_atencion, ol.Estado, ol.FechaCreacion")
            ->orderBy('ol.ApellidosNombres');


        switch ($tipoBusqueda) {
            case 'ApeNom':
                $atenciones = $atenciones->where('ol.ApellidosNombres', 'like', "%$paramBusqueda%");
                break;
            case 'NroHistoriaClinica':
                $atenciones = $atenciones->where('ol.NroHistoriaClinica', '=', "$paramBusqueda");
                break;
            case 'IdAtencion':
                $atenciones = $atenciones->where('ol.id_atencion', '=', $paramBusqueda);
                break;
            default:
                $atenciones = $atenciones->where('NroDocumento', '=', $paramBusqueda);
                break;
        }
        // dd($atenciones->);
        $atenciones = $atenciones->paginate($pageSize);

        return ['status' => 200, 'message' => 'OK', 'resultado' => $atenciones ?? []];
    }
    public function filtrarMesesPorOrdenesPaciente(Request $request)
    {
        $id_atencion       = $request->IdAtencion;
        $apellidos_nombres = $request->ApellidosNombres;
        setlocale(LC_ALL, "es_ES");
        Carbon::setLocale('es');

        $ordenes  = DB::table("OrdenesLaboratorio")->selectRaw("MONTH(FechaCreacion) AS [month], YEAR(FechaCreacion) as [year]");
        if ($id_atencion != null) {
            $ordenes = $ordenes->where('id_atencion', '=', $id_atencion);
        }
        if ($apellidos_nombres != null) {
            $ordenes = $ordenes->where('ApellidosNombres', 'like', "%$apellidos_nombres%");
        }
        $months = $ordenes->groupByRaw("MONTH(FechaCreacion), YEAR(FechaCreacion)")
        ->orderByRaw("YEAR(FechaCreacion) DESC ,MONTH(FechaCreacion) DESC")
            ->get()->transform(function ($row) {
                $dt = new Carbon("$row->year-$row->month-01");
                $str_month = strtoupper($dt->monthName);
                return (object)[
                    'value' => "$row->year-$row->month",
                    'text'  => "$str_month-$row->year"
                ];
            });
        return compact('months');
    }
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
    public function ConsolidadoExamenesPaciente(Request $request)
    {
        $IdPaciente        = $request->IdPaciente ?? '0';
        $apellidos_nombres = $request->apellidos_nombres;
        $id_atencion       = $request->id_atencion ?? '0';
        setlocale(LC_ALL, "es_ES");
        Carbon::setLocale('es');
        $dt = new Carbon($request->fecha . "-01");
        $str_month = $dt->monthName;
        $dt = $dt->format('d-m-Y');
        $data = collect([]);

        $raw = DB::select("SET NOCOUNT ON;EXEC ConsolidadoMensualExamenesPorPaciente ?, ?, ?, ?", ["$IdPaciente", "$apellidos_nombres", "$id_atencion", "$dt"]);
        $records = collect($raw);
        $data->put('records', $records);
        $data->put('nombre', $apellidos_nombres);
        $data->put('str_month', strtoupper($str_month));
        $data->put('id_atencion', $id_atencion);
        Auditoria::Registrar(Auth::user()->IdEmpleado, 'OrdenesLaboratorio', 'Genero_Consolidado_Paciente', '', json_encode($request->all()));
        return (new ConsolidadoMensualPacienteExport())->data($data)
            ->download("CONSOLIDADO MENSUAL DEL PACIENTE $apellidos_nombres" . '.xlsx');
    }
}
