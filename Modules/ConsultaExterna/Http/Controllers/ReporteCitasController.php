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
  
    public function getCitas($request){
        $parametros    = [];
        $sql = "SELECT 
        p.NroHistoriaClinica AS Nº_HC,
        p.NroDocumento AS Nº_Archivo_Cli,
        CONCAT(p.ApellidoPaterno, ' ', p.ApellidoMaterno, ' ', p.PrimerNombre, ' ', p.SegundoNombre, ' ', p.TercerNombre) AS Paciente,
        CONVERT(date, A.FechaEgreso, 23) AS Fecha_Cita,
        TE.Descripcion AS PROFESION_MEDICO,
        CONCAT(e.ApellidoPaterno, ' ', e.ApellidoMaterno, ' ', e.Nombres) AS NOMBRE_MEDICO,
        CONVERT(date, A.FechaEgreso, 23) AS Fecha_Atencion,
        es.Nombre AS [ESPECIALIDAD],
        s.Nombre AS [CONSULTORIO]
        FROM CITAS c 
        INNER JOIN Medicos m ON c.IdMedico = m.IdMedico
        INNER JOIN Empleados e ON m.IdEmpleado = e.IdEmpleado
        INNER JOIN Pacientes p ON p.IdPaciente = c.IdPaciente
        INNER JOIN ATENCIONES A ON c.IdAtencion=A.IdAtencion
        INNER JOIN dbo.TiposEmpleado TE ON e.IdTipoEmpleado = TE.IdTipoEmpleado
        INNER JOIN Especialidades es ON c.IdEspecialidad = es.IdEspecialidad
        INNER JOIN Servicios s ON c.IdServicio = s.IdServicio ";
        if ($request->departamentoId) {
           $sql.= "where es.IdDepartamento = :IdDepartamento ";
           $parametros['IdDepartamento'] = $request->departamentoId;
        }
        if($request->pacienteId){
           //if($request->departamentoId) $sql.= "and pm.IdMedico = :medicoId ";
           $sql.="and  c.IdPaciente = :IdPaciente ";
           $parametros['IdPaciente'] = $request->pacienteId;
        }
        if($request->medicoId){
         //if($request->departamentoId) $sql.= "and pm.IdMedico = :medicoId ";
         $sql.="and  c.IdMedico = :IdMedico ";
         $parametros['IdMedico'] = $request->medicoId;
      }
        if ($request->especialidadId) {
           $sql.= "and es.IdEspecialidad = :IdEspecialidad ";
           $parametros['IdEspecialidad'] = $request->especialidadId;
        }
        if ($request->serviciosId) {
           $sql.= "and s.IdServicio = :IdServicio ";
           $parametros['IdServicio']=$request->serviciosId;
        }
        if($request->fecha_desde || $request->fecha_hasta) {
           if ($request->fecha_desde && $request->fecha_hasta) {
              $sql.="and convert(date,A.FechaEgreso,23) >= :desde ";
              $sql.="and convert(date,A.FechaEgreso,23) <= :hasta ";
              $parametros['desde'] = $request->fecha_desde;
              $parametros['hasta'] = $request->fecha_hasta;
           }else if($request->fecha_desde){
              $sql.="and convert(date,A.FechaEgreso,23) >= :desde ";
              $parametros['desde'] = $request->fecha_desde;
           }else {
              $sql.="and convert(date,A.FechaEgreso,23) <= :hasta ";
              $parametros['hasta'] = $request->fecha_hasta;
           } 
       }
  
     return DB::connection("sqlsrv_sigh")->select($sql,$parametros);
     }
     
     public function reporteCitas(Request $request){
        $data =  $this->getCitas($request);
        $porPagina = $request->itemsPerPage;
        $totalResultados = count($data);
        $paginaActual = $request->page;//request()->query('page', 1);
        $indiceInicio = ($paginaActual - 1) * $porPagina;
        $resultadosPaginados = array_slice($data, $indiceInicio, $porPagina);
        $paginacion = new \Illuminate\Pagination\LengthAwarePaginator(
           $resultadosPaginados, // Elementos de la página actual
           $totalResultados,     // Número total de elementos
           $porPagina,           // Elementos por página
           $paginaActual,        // Página actual
           ['path' => request()->url(), 'query' => request()->query()] // Opciones de URL
        );
        return $paginacion;
     }
     public function buscarServicios(Request $request){
      // return  Especialidad::when($request->data, function($q,$value){
      //                      $q->whereHas('empleado', function($q) use($value){
      //                         $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
      //                      });
      //                })
      //                ->displaySelect();
      return Especialidad::when($request->data, function($q, $value) {
         $q->where('Nombre', 'LIKE', "%$value%"); // Filtra por el nombre de la especialidad
     })
     ->select('Nombre') // Selecciona solo el campo de nombre de la especialidad
     ->get(); // Obtiene los resultados
   }
   public function searchReport(Request $request)
   {
      // Establecer los parámetros para la consulta
      $parametros = [];
      $sql = "SELECT 
        p.NroHistoriaClinica AS Nº_HC,
        p.NroDocumento AS Nº_Archivo_Cli,
        CONCAT(p.ApellidoPaterno, ' ', p.ApellidoMaterno, ' ', p.PrimerNombre, ' ', p.SegundoNombre, ' ', p.TercerNombre) AS Paciente,
        CONVERT(date, A.FechaEgreso, 23) AS Fecha_Cita,
        TE.Descripcion AS PROFESION_MEDICO,
        CONCAT(e.ApellidoPaterno, ' ', e.ApellidoMaterno, ' ', e.Nombres) AS NOMBRE_MEDICO,
        CONVERT(date, A.FechaEgreso, 23) AS Fecha_Atencion,
        es.Nombre AS [ESPECIALIDAD],
        s.Nombre AS [CONSULTORIO]
        FROM CITAS c 
        INNER JOIN Medicos m ON c.IdMedico = m.IdMedico
        INNER JOIN Empleados e ON m.IdEmpleado = e.IdEmpleado
        INNER JOIN Pacientes p ON p.IdPaciente = c.IdPaciente
        INNER JOIN ATENCIONES A ON c.IdAtencion=A.IdAtencion
        INNER JOIN dbo.TiposEmpleado TE ON e.IdTipoEmpleado = TE.IdTipoEmpleado
        INNER JOIN Especialidades es ON c.IdEspecialidad = es.IdEspecialidad
        INNER JOIN Servicios s ON c.IdServicio = s.IdServicio ";

      // Aplicar filtros según el request
      if ($request->departamentoId) {
         $sql .= "WHERE es.IdDepartamento = :IdDepartamento ";
         $parametros['IdDepartamento'] = $request->departamentoId;
      }
      if ($request->pacienteId) {
         $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " c.IdPaciente = :IdPaciente ";
         $parametros['IdPaciente'] = $request->pacienteId;
      }
      if ($request->medicoId) {
         $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " c.IdMedico = :IdMedico ";
         $parametros['IdMedico'] = $request->medicoId;
      }
      if ($request->especialidadId) {
         $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " es.IdEspecialidad = :IdEspecialidad ";
         $parametros['IdEspecialidad'] = $request->especialidadId;
      }
      if ($request->serviciosId) {
         $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " s.IdServicio = :IdServicio ";
         $parametros['IdServicio'] = $request->serviciosId;
      }
      if ($request->fecha_desde || $request->fecha_hasta) {
         if ($request->fecha_desde && $request->fecha_hasta) {
            $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " CONVERT(date, A.FechaEgreso, 23) BETWEEN :desde AND :hasta ";
            $parametros['desde'] = $request->fecha_desde;
            $parametros['hasta'] = $request->fecha_hasta;
         } elseif ($request->fecha_desde) {
            $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " CONVERT(date, A.FechaEgreso, 23) >= :desde ";
            $parametros['desde'] = $request->fecha_desde;
         } else {
            $sql .= (strpos($sql, 'WHERE') === false ? 'WHERE' : 'AND') . " CONVERT(date, A.FechaEgreso, 23) <= :hasta ";
            $parametros['hasta'] = $request->fecha_hasta;
         }
      }

      // Ejecutar la consulta
      $historias = DB::connection('sqlsrv_sigh')->select($sql, $parametros);

      $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;

      // Generar el PDF
      $pdf = new MPDFClass([
         'margin_top'   => 25,
         'margin_bottom' => 20,
         'margin_header' => 5,
         'margin_footer' => 5,
      ]);
      $pdf->loadHeaderView('consultaexterna::reports.header');
      $records = collect($historias)->groupBy(['Fecha_Cita', 'ESPECIALIDAD', 'NOMBRE_MEDICO']);
      $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
      $pdf->loadView('consultaexterna::reports.cita', compact('records'));

      return $pdf->stream('Citas_Solicitadas_' . date('Y-m-d') . '.pdf');
   }


}
