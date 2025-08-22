<?php

namespace App\Http\Controllers\HC;

use App\Exports\CitasSolicitadasCallCenterExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade as PDF;
use App\Classes\MPDFClass;
use App\Exports\CitasSolicitadasExport;
use App\Models\Servicio;
use App\SIGH\Models\Common\Parametro;
use App\User;
use Maatwebsite\Excel\Facades\Excel;

class SolicitadoController extends Controller
{
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());

        return $records->paginate($request->per_page);
    }

    public function getPowerBiUrl()
    {
        $url = Parametro::where('Tipo', 'ADMISION')
                ->where('Codigo', 'Citas')
                ->value('ValorTexto');
        
        return response()->json([
            'url' => $url
        ]);
    }

    public function filters(Request $request)
    {
        $meta = [];
        $meta['servicios'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        $meta['medicos'] = User::whereHas('medico')->DisplaySelect();
        return response()->json($meta);
    }


    public function donwload(Request $request, $type)
    {
        ini_set('pcre.backtrack_limit', "100000000");
        set_time_limit(0);
        $filters = $request->all();
        $filters['type'] = $type;
        $query =  $this->getRecords($filters);
        // dd($query->toSql());
        $fechaMenor = $request->fechaMenor;
        $fechaMayor = $request->fechaMayor;
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;

        switch ($type) {
            case 'pdf':
                $records = $query->get();
                $pdf = new MPDFClass(['margin_top' => 25, 'margin_bottom' => 20, 'margin_header' => 5, 'margin_footer' => 5, "orientation" => "landscape"]);
                $pdf->loadHeaderView('pdf.hc.header');
                $records = (collect($records))->groupBy(['Fecha', 'Servicio', 'Doctor']);
                $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
                $pdf->loadView('pdf.hc.citasSolicitadas', compact('records'));
                return $pdf->stream(date('Y-m-d', strtotime($fechaMenor)) . " - " . date('Y-m-d', strtotime($fechaMayor)) . '.pdf');
                break;
            case 'pdf-admision':
                $records = $query->get();
                $pdf = new MPDFClass(['margin_top' => 25, 'margin_bottom' => 20, 'margin_header' => 5, 'margin_footer' => 5, "orientation" => "landscape"]);
                $pdf->loadHeaderView('pdf.hc.header');
                $records = (collect($records))->groupBy(['Fecha', 'Servicio', 'Doctor']);
                $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
                $pdf->loadView('pdf.hc.citasSolicitadasAdmision', compact('records'));
                return $pdf->stream(date('Y-m-d', strtotime($fechaMenor)) . " - " . date('Y-m-d', strtotime($fechaMayor)) . '.pdf');
                break;
            case 'excel-callcenter':
                $records = $query->get();
                $idServicios = [60, 123, 194, 257, 265, 274, 1293, 1294, 1296, 1297, 1298, 1312, 1354, 1355, 1311, 1316, 1317, 1328, 240, 1295, 1299, 1300, 1301, 1313, 196, 1291, 168, 178, 187, 248, 264, 78, 195, 1356, 199, 132];
                $records = $records->whereNotIn('IdServicio',  $idServicios);
                return Excel::download(new CitasSolicitadasCallCenterExport(collect($records)), "CITAS-SOLICITADAS-CALLCENTER.xlsx");
                break;
            default:
                $records = $query->get();
                return Excel::download(new CitasSolicitadasExport(collect($records),$type), "CITAS-SOLICITADAS.xlsx");
                break;
        }
    }

    private function getRecords(array $request)
    {

        $serviciosId = json_decode($request['serviciosId']);

        $medicoId = $request['medicoId'];
        $date_start = $request['date_start'];
        $date_end = $request['date_end'];
        $date_btw = isset($date_start) && isset($date_end);
        $time_start = $request['time_start'];
        $time_end = $request['time_end'];
        $especialidadId = $request['especialidadId'];
        $tieneEgreso = $request['TieneEgreso'] ?? null; // Nuevo parámetro
        $columns = [
            // DB::raw("CONVERT(DATE,c.Fecha,105) AS Fecha"),
            DB::raw("CONVERT(varchar, c.Fecha, 105) AS Fecha"),
            "c.HoraInicio",
            "c.IdAtencion",
            "at.IdCuentaAtencion",
            "s.IdServicio",
            "p.NroHistoriaClinica",
            "p.ApellidoPaterno",
            "p.ApellidoMaterno",
            "p.PrimerNombre",
            "p.SegundoNombre",
            "p.NroDocumento",
            "his_est.Descripcion AS EstadoHis",
            DB::raw("CAST(at.Edad as varchar(3)) +' '+te.Descripcion  AS Edad"),
            "p.Telefono",
            "ff.Descripcion AS FuenteFinanciamiento",
            "s.Nombre as Servicio",
            "at_da.NroReferenciaOrigen as NroReferencia",
            "estb.Nombre as Referencia",
            DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres  AS Doctor"),
            // **AQUI** agregamos los campos de egreso:
            DB::raw("CONVERT(varchar, at.FechaEgreso, 105) AS FechaEgreso"),
            "at.HoraEgreso",
        ];

        if (needle($request)->type == 'excel-tec-enfermeria') {
            array_push($columns, DB::raw("STUFF((SELECT ' - (' + RTRIM([CodigoCIE10])+') '+[Descripcion]
            FROM AtencionesDiagnosticos AS ATE_DIAG
            INNER JOIN Diagnosticos DIAG ON ATE_DIAG.IdDiagnostico = DIAG.IdDiagnostico
            WHERE ATE_DIAG.IdAtencion = c.IdAtencion
            GROUP BY [CodigoCIE10],[Descripcion]
              ORDER BY  [Descripcion]
              FOR XML PATH(''),TYPE).value('(./text())[1]','VARCHAR(MAX)')
            ,1,2,'') AS Diagnosticos"));
        }

        if (needle($request)->type == 'pdf-admision') {
            $newCols = ['at_previa.FechaIngresoFmt', 'at_previa.ServicioIngreso','at_previa.IdAtencion as IdAtencionPrevia',
            DB::raw("CASE WHEN mov_hc.IdAtencion IS NOT NULL THEN 'SI' ELSE 'NO' END AS Devuelto")];
            $columns = array_merge($columns, $newCols);
        }

        $query = DB::connection('sqlsrv_sigh')->table("Citas as c")
            ->select($columns)
            ->join("Pacientes as p", "p.IdPaciente", "=", "c.IdPaciente")
            ->join("Atenciones as at", "at.IdAtencion", "=", "c.IdAtencion")
            ->join("FuentesFinanciamiento as ff", "ff.IdFuenteFinanciamiento", "=", "at.idFuenteFinanciamiento")
            ->join("Servicios as s", "s.IdServicio", "=", "c.IdServicio")
            ->leftJoin("Medicos as m", "m.IdMedico", "=", "c.IdMedico")
            ->leftJoin("Empleados as e", "e.IdEmpleado", "=", "m.IdEmpleado")
            ->leftJoin("TiposEdad as te", "at.IdTipoEdad", "=", "te.IdTipoEdad")
            ->leftJoin("AtencionesDatosAdicionales as at_da", "at.IdAtencion", "=", "at_da.idAtencion")
            ->leftJoin("Establecimientos as estb", "at_da.IdEstablecimientoOrigen", "=", "estb.IdEstablecimiento")
            // ->whereRaw("(CAST(c.Fecha as date) BETWEEN '$date_start' AND '$date_end')")
            ->leftJoin("SISJAEN.dbo.HisAtenciones as his_at", "at.IdAtencion", "=", "his_at.IdAtencion")
            ->leftJoin("SISJAEN.dbo.HisEstados as his_est", "his_at.IdEstado", "=", "his_est.Id")
            ->orderByRaw("c.Fecha,s.Nombre,c.HoraInicio");
            // Filtro para Tiene Egreso
            if ($tieneEgreso == '1') {
                $query->whereNotNull('at.FechaEgreso');
            } elseif ($tieneEgreso == '0') {
                $query->whereNull('at.FechaEgreso');
            }
            // dd($date_btw, $date_start, $date_end);
        isset($date_start) && !$date_btw && $query->whereRaw("(CAST(c.Fecha as date) >= '$date_end')");
        isset($date_end) && !$date_btw && $query->whereRaw("(CAST(c.Fecha as date) <= '$date_end')");
        $date_btw && $query->whereRaw("(CAST(c.Fecha as date) BETWEEN '$date_start' AND '$date_end')");


        if (needle($request)->type == 'pdf-admision') {
            $query->leftJoin("SISJAEN.dbo.HGJ_ULTIMA_ATENCION_COMPLETADA_VIEW as at_previa", "at.IdPaciente", "=", "at_previa.IdPaciente");
            $query->leftJoin('MovimientosHistoriaClinica AS mov_hc', function($join){
                $join->on('mov_hc.IdAtencion', '=', 'at_previa.IdAtencion');
                $join->where('mov_hc.IdMotivo', '=', 9);
            });
        }

        // isset($serviciosId) && $query->whereIn("c.IdServicio", $serviciosId);
        isset($serviciosId) && $query->where("c.IdServicio", $serviciosId);
        isset($medicoId) && $query->where("c.IdMedico",  $medicoId);
        isset($especialidadId) && $query->where("c.IdEspecialidad",  $especialidadId);
        isset($time_start) && isset($time_end) && $query->whereRaw("(c.HoraInicio BETWEEN '$time_start' AND '$time_end')");
        // isset($request['hc']) && $query->where("p.NroHistoriaClinica",  $request['hc']);
        // isset($request['idCuenta']) && $query->where("at.IdCuentaAtencion",  $request['idCuenta']);



        $query->when($request['BuscarPor'] == 'NroCuenta' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->where('at.IdCuentaAtencion', $request['BuscarTexto']);
        });
        $query->when($request['BuscarPor'] == 'NumeroHistoria' && !empty($request['BuscarTexto']), function($query) use ($request) {
            $query->where('p.NroDocumento', $request['BuscarTexto']);
        });
    
        $query->when($request['BuscarPor'] == 'NumeroArchivo' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->where('p.NroHistoriaClinica', $request['BuscarTexto']);
        
        });
        $query->when($request['BuscarPor'] == 'ApellidosNombres' && !empty($request['BuscarTexto']), function($query) use ($request) {
            $name = str_replace(' ', '', trim($request['BuscarTexto']));
                $query->whereRaw("RTRIM(CONCAT(p.ApellidoPaterno, p.ApellidoMaterno, p.PrimerNombre, p.SegundoNombre)) like '%$name%'");
         
        });
        
        // isset($request['nro_documento']) && $query->where("p.NroDocumento",  $request['nro_documento']);
        // dd($query->toSql());

        return $query;
    }
    public function searchReport(Request $request)
    {
        $fechaMenor = $request->fechaMenor;
        $fechaMayor = $request->fechaMayor;
        $tiempoMenor = $request->tiempoMenor;
        $tiempoMayor = $request->tiempoMayor;
        $condition = "(CAST(c.Fecha as date) BETWEEN '$fechaMenor' AND '$fechaMayor')";
        if ($tiempoMenor != 'null' & $tiempoMayor != 'null') {
            $condition = $condition . " AND (c.HoraInicio BETWEEN '$tiempoMenor' AND '$tiempoMayor')";
        }
        $historias = DB::connection('sqlsrv_sigh')->table("Citas as c")
            ->join("Pacientes as p", "p.IdPaciente", "=", "c.IdPaciente")
            ->join("Atenciones as at", "at.IdAtencion", "=", "c.IdAtencion")
            ->join("FuentesFinanciamiento as ff", "ff.IdFuenteFinanciamiento", "=", "at.idFuenteFinanciamiento")
            ->join("Servicios as s", "s.IdServicio", "=", "c.IdServicio")
            ->leftJoin("Medicos as m", "m.IdMedico", "=", "c.IdMedico")
            ->leftJoin("Empleados as e", "e.IdEmpleado", "=", "m.IdEmpleado")
            ->leftJoin("TiposEdad as te", "at.IdTipoEdad", "=", "te.IdTipoEdad")
            ->leftJoin("AtencionesDatosAdicionales as at_da", "at.IdAtencion", "=", "at_da.idAtencion")
            ->leftJoin("Establecimientos as estb", "at_da.IdEstablecimientoOrigen", "=", "estb.IdEstablecimiento")
            ->select(
                DB::raw("CONVERT(DATE,c.Fecha,105) AS Fecha"),
                "c.HoraInicio",
                "c.IdAtencion",
                "at.IdCuentaAtencion",
                "s.IdServicio",
                "p.NroHistoriaClinica",
                "p.ApellidoPaterno",
                "p.ApellidoMaterno",
                "p.PrimerNombre",
                "p.SegundoNombre",
                "p.NroDocumento",
                DB::raw("CAST(at.Edad as varchar(3)) +' '+te.Descripcion  AS Edad"),
                "p.Telefono",
                "ff.Descripcion AS FuenteFinanciamiento",
                "s.Nombre as Servicio",
                "estb.Nombre as Referencia",
                DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres  AS Doctor")
            )
            ->orderByRaw("c.Fecha,s.Nombre,c.HoraInicio")
            ->whereRaw($condition)
            ->get();


        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;

        if ($request->formato === 'pdf') {
            $pdf = new MPDFClass(
                [
                    'margin_top'   => 25,
                    'margin_bottom' => 20,
                    'margin_header'        => 5,
                    'margin_footer'        => 5,
                ]
            );
            $pdf->loadHeaderView('pdf.hc.header');
            $records = (collect($historias))->groupBy(['Fecha', 'Servicio', 'Doctor']);
            $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
            $pdf->loadView('pdf.hc.citasSolicitadas', compact('records'));
            return $pdf->stream(date('Y-m-d', strtotime($fechaMenor)) . " - " . date('Y-m-d', strtotime($fechaMayor)) . '.pdf');
        } else if ($request->formato === 'excel') {
            return Excel::download(new CitasSolicitadasExport(collect($historias)), "CITAS-SOLICITADAS.xlsx");
        } else {
            $idServicios = [60, 123, 194, 257, 265, 274, 1293, 1294, 1296, 1297, 1298, 1312, 1354, 1355, 1311, 1316, 1317, 1328, 240, 1295, 1299, 1300, 1301, 1313, 196, 1291, 168, 178, 187, 248, 264, 78, 195, 1356, 199, 132];
            $historias = $historias->whereNotIn('IdServicio',  $idServicios);
            return Excel::download(new CitasSolicitadasCallCenterExport(collect($historias)), "CITAS-SOLICITADAS-CALLCENTER.xlsx");
        }
    }
}
