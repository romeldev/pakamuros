<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Common\CuentaAtencion;
use Modules\Programacion\Models\Consultorio;
use Modules\ConsultaExterna\Http\Resources\AtencionFormatoResource;
use App\Classes\MPDFClass;
use App\Exports\CitasSolicitadasExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use App\Exports\CitasSolicitadasCallCenterExport;


class ReporteCitasController extends Controller
{

   public function records(Request $request)
   {
      // $records = $this->getCitas($request);
      $records = $this->getRecords($request->all());


      // return response()->json($records->paginate($request->input('per_page', 15)));
       return $records->paginate($request->per_page);
   }

   public function donwload(Request $request, $type)
   {
       ini_set('pcre.backtrack_limit', "100000000");
       set_time_limit(0);
       $filters = $request->all();
       $filters['type'] = $type;
       $query =  $this->getCitas($filters);
      // $query = $this->getCitas(new Request($filters));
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

   public function getCitas(Request $request)
   {
       $serviciosId = json_decode($request['serviciosId']);
       $medicoId = $request['medicoId'];
       $date_start = $request['date_start'];
       $date_end = $request['date_end'];
       $date_btw = isset($date_start) && isset($date_end);
       $time_start = $request['time_start'];
       $time_end = $request['time_end'];
       $especialidadId = $request['especialidadId'];
   
       // Definir las columnas que se van a seleccionar
       $columns = [
           'p.NroHistoriaClinica',
           'p.NroDocumento',
           DB::raw("CONCAT(p.ApellidoPaterno, ' ', p.ApellidoMaterno, ' ', p.PrimerNombre, ' ', p.SegundoNombre) AS Paciente"),
           DB::raw("CONVERT(date, A.FechaEgreso, 23) AS Fecha_Cita"),
           'TE.Descripcion AS PROFESION_MEDICO',
           DB::raw("CONCAT(e.ApellidoPaterno, ' ', e.ApellidoMaterno, ' ', e.Nombres) AS NOMBRE_MEDICO"),
           DB::raw("CONVERT(date, A.FechaEgreso, 23) AS Fecha_Atencion"),
           'es.Nombre AS ESPECIALIDAD',
           's.Nombre AS CONSULTORIO'
       ];
   
       // Construcción de la consulta8
       $query = DB::connection('sqlsrv_sigh')->table("Citas as c")
           ->select($columns)
           ->join('Medicos as m', 'c.IdMedico', '=', 'm.IdMedico')
           ->join('Empleados as e', 'm.IdEmpleado', '=', 'e.IdEmpleado')
           ->join('Pacientes as p', 'p.IdPaciente', '=', 'c.IdPaciente')
           ->join('ATENCIONES as A', 'c.IdAtencion', '=', 'A.IdAtencion')
           ->join('dbo.TiposEmpleado as TE', 'e.IdTipoEmpleado', '=', 'TE.IdTipoEmpleado')
           ->join('Especialidades as es', 'c.IdEspecialidad', '=', 'es.IdEspecialidad')
           ->join('Servicios as s', 'c.IdServicio', '=', 's.IdServicio')
           ->orderBy('A.FechaEgreso', 'asc');
   
       // Filtros por fecha
       if (isset($date_start) && !$date_btw) {
           $query->whereRaw("(CAST(A.FechaEgreso as date) >= '$date_start')");
       }
       if (isset($date_end) && !$date_btw) {
           $query->whereRaw("(CAST(A.FechaEgreso as date) <= '$date_end')");
       }
       if ($date_btw) {
           $query->whereRaw("(CAST(A.FechaEgreso as date) BETWEEN '$date_start' AND '$date_end')");
       }
   
       // Condicionales de búsqueda
       if ($request->input('BuscarPor') == 'NroCuenta' && !empty($request->input('BuscarTexto'))) {
           $query->where('A.IdCuentaAtencion', $request->input('BuscarTexto'));
       }
   
       $query->when($request['BuscarPor'] == 'NumeroHistoria' && !empty($request['BuscarTexto']), function ($query) use ($request) {
           $query->where('p.NroDocumento', $request['BuscarTexto']);
       });
   
       $query->when($request['BuscarPor'] == 'NumeroArchivo' && !empty($request['BuscarTexto']), function ($query) use ($request) {
           $query->where('p.NroHistoriaClinica', $request['BuscarTexto']);
       });
   
       $query->when($request['BuscarPor'] == 'ApellidosNombres' && !empty($request['BuscarTexto']), function ($query) use ($request) {
           $name = str_replace(' ', '', trim($request['BuscarTexto']));
           $query->whereRaw("RTRIM(CONCAT(p.ApellidoPaterno, p.ApellidoMaterno, p.PrimerNombre, p.SegundoNombre)) like '%$name%'");
       });
   
       // Filtros adicionales
       if (isset($serviciosId)) {
           $query->where('c.IdServicio', $serviciosId);
       }
       if (isset($medicoId)) {
           $query->where('c.IdMedico', $medicoId);
       }
       if (isset($especialidadId)) {
           $query->where('c.IdEspecialidad', $especialidadId);
       }
       if (isset($time_start) && isset($time_end)) {
           $query->whereRaw("(c.HoraInicio BETWEEN '$time_start' AND '$time_end')");
       }
   
       // Ejecutar la consulta y obtener los resultados
      //  $citas = $query->get();
   
       return $query;

   }
//    public function getCitas(array $request)
//    {
//        $serviciosId = json_decode($request['serviciosId']);
       
//        $medicoId = $request['medicoId'];
//        $date_start = $request['date_start'];
//        $date_end = $request['date_end'];
//        $date_btw = isset($date_start) && isset($date_end);
//        $time_start = $request['time_start'];
//        $time_end = $request['time_end'];
//        $especialidadId = $request['especialidadId'];
   
//        // Definir las columnas que se van a seleccionar
//        $columns = [
//            'p.NroHistoriaClinica',
//            'p.NroDocumento',
//            DB::raw("CONCAT(p.ApellidoPaterno, ' ', p.ApellidoMaterno, ' ', p.PrimerNombre, ' ', p.SegundoNombre) AS Paciente"),
//            DB::raw("CONVERT(date, A.FechaEgreso, 23) AS Fecha_Cita"),
//            'TE.Descripcion AS PROFESION_MEDICO',
//            DB::raw("CONCAT(e.ApellidoPaterno, ' ', e.ApellidoMaterno, ' ', e.Nombres) AS NOMBRE_MEDICO"),
//            DB::raw("CONVERT(date, A.FechaEgreso, 23) AS Fecha_Atencion"),
//            'es.Nombre AS ESPECIALIDAD',
//            's.Nombre AS CONSULTORIO'
//        ];
   
//        // Construcción de la consulta
//        $query = DB::connection('sqlsrv_sigh')->table("Citas as c")
//            ->select($columns)
//            ->join('Medicos as m', 'c.IdMedico', '=', 'm.IdMedico')
//            ->join('Empleados as e', 'm.IdEmpleado', '=', 'e.IdEmpleado')
//            ->join('Pacientes as p', 'p.IdPaciente', '=', 'c.IdPaciente')
//            ->join('ATENCIONES as A', 'c.IdAtencion', '=', 'A.IdAtencion')
//            ->join('dbo.TiposEmpleado as TE', 'e.IdTipoEmpleado', '=', 'TE.IdTipoEmpleado')
//            ->join('Especialidades as es', 'c.IdEspecialidad', '=', 'es.IdEspecialidad')
//            ->join('Servicios as s', 'c.IdServicio', '=', 's.IdServicio')
//            ->orderBy('A.FechaEgreso', 'asc');
   
//        // Filtros por fecha
//        if (isset($date_start) && !$date_btw) {
//            $query->whereRaw("(CAST(A.FechaEgreso as date) >= '$date_start')");
//        }
//        if (isset($date_end) && !$date_btw) {
//            $query->whereRaw("(CAST(A.FechaEgreso as date) <= '$date_end')");
//        }
//        if ($date_btw) {
//            $query->whereRaw("(CAST(A.FechaEgreso as date) BETWEEN '$date_start' AND '$date_end')");
//        }
   
//        // Condicionales de búsqueda
//       //  if ($request->input('BuscarPor') == 'NroCuenta' && !empty($request->input('BuscarTexto'))) {
//       //      $query->where('A.IdCuentaAtencion', $request->input('BuscarTexto'));
//       //  }
   
//        $query->when($request['BuscarPor'] == 'NumeroHistoria' && !empty($request['BuscarTexto']), function ($query) use ($request) {
//            $query->where('p.NroDocumento', $request['BuscarTexto']);
//        });
   
//        $query->when($request['BuscarPor'] == 'NumeroArchivo' && !empty($request['BuscarTexto']), function ($query) use ($request) {
//            $query->where('p.NroHistoriaClinica', $request['BuscarTexto']);
//        });
   
//        $query->when($request['BuscarPor'] == 'ApellidosNombres' && !empty($request['BuscarTexto']), function ($query) use ($request) {
//            $name = str_replace(' ', '', trim($request['BuscarTexto']));
//            $query->whereRaw("RTRIM(CONCAT(p.ApellidoPaterno, p.ApellidoMaterno, p.PrimerNombre, p.SegundoNombre)) like '%$name%'");
//        });
   
//        // Filtros adicionales
//        if (isset($serviciosId)) {
//            $query->where('c.IdServicio', $serviciosId);
//        }
//        if (isset($medicoId)) {
//            $query->where('c.IdMedico', $medicoId);
//        }
//        if (isset($especialidadId)) {
//            $query->where('c.IdEspecialidad', $especialidadId);
//        }
//        if (isset($time_start) && isset($time_end)) {
//            $query->whereRaw("(c.HoraInicio BETWEEN '$time_start' AND '$time_end')");
//        }
   
//        // Ejecutar la consulta y obtener los resultados
//       //  $citas = $query->get();
   
//        return $query;

//    }

   public function reporteCitas(Request $request)
   {
       // Obtenemos los datos de las citas como un array.
    //    $data = $this->getCitas($request->all())->toArray();
       $data = $this->getCitas($request);
   
       // Parámetros de paginación
       $porPagina = $request->input('itemsPerPage', 10); // Elementos por página, 10 por defecto
       $paginaActual = $request->input('page', 1); // Página actual, 1 por defecto
   
       // Calcular el índice inicial y extraer los elementos de la página actual
    //    $indiceInicio = ($paginaActual - 1) * $porPagina;
    //    $resultadosPaginados = array_slice($data, $indiceInicio, $porPagina);
        $porPagina = $porPagina > 0 ? $porPagina : 10;
        $paginaActual = $paginaActual > 0 ? $paginaActual : 1;
        $resultadosPaginados = $data->forPage($paginaActual, $porPagina);

   
       // Crear la instancia de LengthAwarePaginator con los datos paginados
       $paginacion = new \Illuminate\Pagination\LengthAwarePaginator(
           $resultadosPaginados, // Elementos de la página actual
        //    count($data),  
           $data->count(),         // Número total de elementos
           $porPagina,           // Elementos por página
           $paginaActual,        // Página actual
           ['path' => $request->url(), 'query' => $request->query()] // Opciones de URL
       );
   
       return response()->json($paginacion);
   }
   public function buscarServicios(Request $request)
   {
      // return  Especialidad::when($request->data, function($q,$value){
      //                      $q->whereHas('empleado', function($q) use($value){
      //                         $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
      //                      });
      //                })
      //                ->displaySelect();
      return Especialidad::when($request->data, function ($q, $value) {
         $q->where('Nombre', 'LIKE', "%$value%"); // Filtra por el nombre de la especialidad
      })
         ->select('Nombre') // Selecciona solo el campo de nombre de la especialidad
         ->get(); // Obtiene los resultados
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
           $pdf->loadView('pdf.consulta_externa.citas.citasReporte', compact('records'));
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
