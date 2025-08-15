<?php

namespace Modules\Programacion\Http\Controllers;

use App\Exports\ProgramacionMedica;
use App\SIGH\Models\Common\Parametro;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Programacion\Models\Medico;

class ReporteController extends Controller
{
   public function getProgramacionMedica($request){

      $query = DB::connection('sqlsrv_sigh')
         ->table('ProgramacionMedica as pm')
         ->select([
            'pm.IdProgramacion AS IDPROG',
            'es.IdDepartamento',
            'd.Nombre',
            'm.IdMedico',
            'TE.Descripcion AS PROFESION_MEDICO',
            'e.DNI',
            DB::raw("CONCAT(e.ApellidoPaterno, ' ', e.ApellidoMaterno, ' ', e.Nombres) AS NOMBRE_MEDICO"),
            DB::raw("CONVERT(date, pm.Fecha, 23) AS FECHA_PROGR"),
            'pm.TiempoPromedioAtencion AS TIEMPO_ATENCION',
            'rt.Turno AS REF_TURNO',
            't.Descripcion AS TURNO',
            'pm.HoraInicio AS HORA_INICIO',
            'pm.HoraFin AS HORA_FIN',
            'es.IdEspecialidad',
            'es.Nombre AS ESPECIALIDAD',
            's.Nombre AS CONSULTORIO',
            DB::raw("DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion AS CUPOS_TOTAL"),
            DB::raw("COUNT(c.IdProgramacion) AS CUPOS_ASIGNADOS"),
            DB::raw("(DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion) - COUNT(c.IdProgramacion) + 
                     CASE WHEN COUNT(c.IdProgramacion) - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion) > 0 
                           THEN COUNT(c.IdProgramacion) - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion) 
                           ELSE 0 
                     END AS CUPOS_LIBRES"),
            DB::raw("CASE WHEN COUNT(c.IdProgramacion) - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion) > 0 
                           THEN COUNT(c.IdProgramacion) - (DATEDIFF(MINUTE, pm.HoraInicio, pm.HoraFinProgramacion) / pm.TiempoPromedioAtencion) 
                           ELSE 0 
                     END AS CUPOS_ADICIONALES")
         ])
         ->join('Medicos as m', 'pm.IdMedico', '=', 'm.IdMedico')
         ->join('Empleados as e', 'm.IdEmpleado', '=', 'e.IdEmpleado')
         ->join('TiposEmpleado as TE', 'e.IdTipoEmpleado', '=', 'TE.IdTipoEmpleado')
         ->leftJoin('Citas as c', 'pm.IdProgramacion', '=', 'c.IdProgramacion')
         ->join('Turnos as t', 'pm.IdTurno', '=', 't.IdTurno')
         ->join('RefConTurnosUPS as rt', 't.IdTipoTurnoRef', '=', 'rt.IdTurno')
         ->join('Especialidades as es', 'pm.IdEspecialidad', '=', 'es.IdEspecialidad')
         ->join('Servicios as s', 'pm.IdServicio', '=', 's.IdServicio')
         ->join('DepartamentosHospital as d', 'es.IdDepartamento', '=', 'd.IdDepartamento')
         ->when($request->departamentoId, function($q, $value){
            $q->where('es.IdDepartamento', $value);
         })
         ->when($request->medicoId, function($q, $value){
            $q->where('pm.IdMedico', $value);
         })
         ->when($request->especialidadId, function($q, $value){
            $q->where('es.IdEspecialidad', $value);
         })
         ->when($request->servicioId, function($q, $value){
            $q->where('s.IdServicio', $value);
         })
         ->when($request->fecha_desde || $request->fecha_hasta, function($q, $value) use($request){
            if ($request->fecha_desde && $request->fecha_hasta) {
               $q->whereBetween(DB::raw('CONVERT(date, pm.Fecha, 23)'), [$request->fecha_desde, $request->fecha_hasta]);
            } elseif ($request->fecha_desde) {
               $q->where(DB::raw('CONVERT(date, pm.Fecha, 23)'), '>=', $request->fecha_desde);
            } else {
               $q->where(DB::raw('CONVERT(date, pm.Fecha, 23)'), '<=', $request->fecha_hasta);
            }
         })
         ->groupBy([
            'e.DNI',
            'm.IdMedico',
            'e.ApellidoPaterno',
            'TE.Descripcion',
            'e.ApellidoMaterno',
            'e.Nombres',
            'pm.IdProgramacion',
            'pm.Fecha',
            'pm.HoraInicio',
            'pm.HoraFin',
            'pm.HoraFinProgramacion',
            'es.IdEspecialidad',
            'es.Nombre',
            's.Nombre',
            't.Descripcion',
            't.Codigo',
            'rt.turno',
            'pm.TiempoPromedioAtencion',
            'es.IdDepartamento',
            'd.Nombre'
         ])
         ->orderBy('pm.Fecha', 'desc')
         ->orderBy('pm.HoraInicio');

      
      return $query;

      
   }
   public function programacionMedicaExportExcel(Request $request){
      $data = $this->getProgramacionMedica($request)->get();
      return Excel::download(new ProgramacionMedica ($data,$request->fecha_desde,$request->fecha_hasta), 'ProgramacionMedica.xlsx');
   }
   public function programacionMedica(Request $request)
   {
      // obtenemos la paginación
      $paginado = $this->getProgramacionMedica($request)->paginate($request->itemsPerPage);

      // obtenemos el valor del parámetro
      $urlPowerBi = Parametro::where('Tipo', 'ADMISION')
                     ->where('Codigo', 'CitasDisponibles')
                     ->value('ValorTexto');

      // Convertimos el paginador a array y añadimos la url en el mismo nivel
      $response = $paginado->toArray();
      $response['urlPowerBi'] = $urlPowerBi;

      return response()->json($response);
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
