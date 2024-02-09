<?php

namespace Modules\Programacion\Http\Controllers;

use App\Exports\ProgramacionMedica;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Programacion\Models\Medico;

class ReporteController extends Controller
{
   public function getProgramacionMedica($request){
      $parametros    = [];
      $sql = "SELECT 
      pm.IdProgramacion AS [IDPROG],
      es.IdDepartamento,
      d.Nombre,
      m.IdMedico,
      TE.Descripcion AS PROFESION_MEDICO,
      e.DNI,
      CONCAT(e.ApellidoPaterno, ' ', e.ApellidoMaterno, ' ', e.Nombres) AS NOMBRE_MEDICO,
      CONVERT(date,pm.Fecha,23) AS [FECHA_PROGR],
      pm.TiempoPromedioAtencion AS TIEMPO_ATENCION,
      rt.Turno AS [REF_TURNO],
      t.Descripcion AS [TURNO],   
      pm.HoraInicio AS [HORA_INICIO],
      pm.HoraFin AS [HORA_FIN],
      es.IdEspecialidad,
      es.Nombre AS [ESPECIALIDAD],
      s.Nombre AS [CONSULTORIO],
      DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion AS CUPOS_TOTAL,
      COUNT(c.IdProgramacion) AS CUPOS_ASIGNADOS,
      CUPOS_LIBRES = (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion)
                           - COUNT(c.IdProgramacion)
                           + (CASE
                                    WHEN COUNT(c.IdProgramacion)
                                       - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion)
                                          / pm.TiempoPromedioAtencion
                                          ) > 0 THEN
                                       COUNT(c.IdProgramacion)
                                       - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion)
                                    ELSE
                                       0
                              END
                              ),
      CUPOS_ADICIONALES = (CASE
                              WHEN COUNT(c.IdProgramacion)
                                    - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion)
                                       / pm.TiempoPromedioAtencion
                                    ) > 0 THEN
                                 COUNT(c.IdProgramacion)
                                 - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion)
                                    / pm.TiempoPromedioAtencion
                                    )
                              ELSE
                                 0
                           END
                        )
      FROM ProgramacionMedica pm
      INNER JOIN Medicos m ON pm.IdMedico = m.IdMedico
      INNER JOIN Empleados e ON m.IdEmpleado = e.IdEmpleado
      INNER JOIN dbo.TiposEmpleado TE ON e.IdTipoEmpleado = TE.IdTipoEmpleado
      LEFT JOIN Citas c ON pm.IdProgramacion = c.IdProgramacion
      INNER JOIN Turnos t ON pm.IdTurno = t.IdTurno
      INNER JOIN dbo.RefConTurnosUPS rt ON t.IdTipoTurnoRef=rt.IdTurno
      INNER JOIN Especialidades es ON pm.IdEspecialidad = es.IdEspecialidad
      INNER JOIN Servicios s ON pm.IdServicio = s.IdServicio
      INNER JOIN DepartamentosHospital d on es.IdDepartamento=d.IdDepartamento ";
      if ($request->departamentoId) {
         $sql.= "where es.IdDepartamento = :IdDepartamento ";
         $parametros['IdDepartamento'] = $request->departamentoId;
      }
      if($request->medicoId){
         //if($request->departamentoId) $sql.= "and pm.IdMedico = :medicoId ";
         $sql.="and  pm.IdMedico = :IdMedico ";
         $parametros['IdMedico'] = $request->medicoId;
      }
      if ($request->especialidadId) {
         $sql.= "and es.IdEspecialidad = :IdEspecialidad ";
         $parametros['IdEspecialidad'] = $request->especialidadId;
      }
      if ($request->servicioId) {
         $sql.= "and s.IdServicio = :IdServicio ";
         $parametros['IdServicio']=$request->servicioId;
      }
      if($request->fecha_desde || $request->fecha_hasta) {
         if ($request->fecha_desde && $request->fecha_hasta) {
            $sql.="and convert(date,pm.Fecha,23) >= :desde ";
            $sql.="and convert(date,pm.Fecha,23) <= :hasta ";
            $parametros['desde'] = $request->fecha_desde;
            $parametros['hasta'] = $request->fecha_hasta;
         }else if($request->fecha_desde){
            $sql.="and convert(date,pm.Fecha,23) >= :desde ";
            $parametros['desde'] = $request->fecha_desde;
         }else {
            $sql.="and convert(date,pm.Fecha,23) <= :hasta ";
            $parametros['hasta'] = $request->fecha_hasta;
         } 
     }
      $sql.=" GROUP BY e.DNI,
                 m.IdMedico,
                 e.ApellidoPaterno,
                 TE.Descripcion,
                 e.ApellidoMaterno,
                 e.Nombres,
                 pm.IdProgramacion,
                 pm.Fecha,
                 pm.HoraInicio,
                 pm.HoraFin,
                 pm.HoraFinProgramacion,
                 es.IdEspecialidad,
                 es.Nombre,
                 s.Nombre,
                 t.Descripcion,
                 t.Codigo,
                 rt.turno,
                 pm.TiempoPromedioAtencion,
                 es.IdDepartamento,
                 d.Nombre
        ORDER BY pm.Fecha DESC,
                 HORA_INICIO";

   return DB::connection("sqlsrv_sigh")->select($sql,$parametros);
   }
   public function programacionMedicaExportExcel(Request $request){
      $data = $this->getProgramacionMedica($request);
      return Excel::download(new ProgramacionMedica ($data,$request->fecha_desde,$request->fecha_hasta), 'ProgramacionMedica.xlsx');
   }
   public function programacionMedica(Request $request){
      //dd($request->all());
      $data =  $this->getProgramacionMedica($request);
      $porPagina = $request->itemsPerPage;
      $totalResultados = count($data);
      //$totalPaginas = ceil($totalResultados / $porPagina);
      $paginaActual = $request->page;//request()->query('page', 1);
      // Calcular el índice inicial del resultado
      $indiceInicio = ($paginaActual - 1) * $porPagina;
      // Obtener los resultados para la página actual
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

   public function buscarMedico(Request $request){
      return  Medico::when($request->data, function($q,$value){
                           $q->whereHas('empleado', function($q) use($value){
                              $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
                           });
                     })
                     ->displaySelect();
   }
      
}
