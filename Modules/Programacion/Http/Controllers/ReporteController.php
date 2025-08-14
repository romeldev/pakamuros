<?php

namespace Modules\Programacion\Http\Controllers;

use App\Exports\ProgramacionMedica;
use App\Exports\ProgramacionAsistencial;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Programacion\Models\Medico;
use Modules\Common\Models\Parametro;
use DateTime;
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
   public function programacionMedica(Request $request){

      return $this->getProgramacionMedica($request)->paginate($request->itemsPerPage);

   }

   public function buscarMedico(Request $request){
      return  Medico::when($request->data, function($q,$value){
                           $q->whereHas('empleado', function($q) use($value){
                              $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
                           });
                     })
                     ->displaySelect();
   }

   public function getMesDias($anio, $mes){
      //dado el año y mes obtener dias, por ejemplo año 2025 mes 08. tine 31 dias el dia 1 es viernes (V), 2 sabado(S)...
      $dias = [];
      $diasMes = \Carbon\Carbon::create($anio, $mes, 1)->daysInMonth;
      $diasSemana = ['D', 'L', 'M', 'M', 'J', 'V', 'S']; // Domingo a Sábado
      for ($d = 1; $d <= $diasMes; $d++) {
          $fecha = \Carbon\Carbon::create($anio, $mes, $d);
          $dias[] = [
              'dia' => $d,
              'nombre' => $diasSemana[$fecha->dayOfWeek]
          ];
      }
      return $dias;
   }

   // public function formatoreporte($results){

   //    $turnosPosibles = ['M', 'T', 'N', 'GD', 'GN', 'M/T', 'D', 'V', 'L', 'F', 'TC'];
   //    $data = [];

   //    foreach ($results as $row) {
   //       $dni = $row->DNI;

   //       if (!isset($data[$dni])) {
   //          // Inicializamos horas_por_turno con todos los turnos en 0
   //          $horasPorTurnoInicial = array_fill_keys($turnosPosibles, 0);

   //          $data[$dni] = [
   //                'dni' => $dni,
   //                'apellido_paterno' => $row->ApellidoPaterno,
   //                'apellido_materno' => $row->ApellidoMaterno,
   //                'nombres' => $row->Nombres,
   //                'regimen_laboral' => $row->RegimenLaboral,
   //                'horas_totales' => 0,
   //                'turno_dia' => [],
   //                'horas_por_turno' => $horasPorTurnoInicial
   //          ];
   //       }

   //       // Calcular horas
   //       $horaInicio = new DateTime($row->HoraInicio);
   //       $horaFin = new DateTime($row->HoraFin);
   //       $diffHoras = ($horaFin->getTimestamp() - $horaInicio->getTimestamp()) / 3600;

   //       // Acumular horas totales
   //       $data[$dni]['horas_totales'] += $diffHoras;

   //       // Guardar turno del día
   //       $data[$dni]['turno_dia'][] = [
   //          'numero_dia' => (int) date('j', strtotime($row->Fecha)),
   //          'codigo_turno' => $row->CodigoTurno
   //       ];

   //       // Sumar horas por turno (si no está en la lista lo ignoramos)
   //       if (array_key_exists($row->CodigoTurno, $data[$dni]['horas_por_turno'])) {
   //          $data[$dni]['horas_por_turno'][$row->CodigoTurno] += $diffHoras;
   //       }
   //    }
   //    // Pasar de array asociativo a indexado
   //    $data = array_values($data);

   //    return $data;
   // }

   // public function formatoreporte($results, $mesDia){

   //    $turnosPosibles = ['M', 'T', 'N', 'GD', 'GN', 'M/T', 'D', 'V', 'L', 'F', 'TC'];
   //    $data = [];

   //    foreach ($results as $row) {
   //       $dni = $row->DNI;

   //       if (!isset($data[$dni])) {
   //             $horasPorTurnoInicial = array_fill_keys($turnosPosibles, 0);

   //             $data[$dni] = [
   //                'dni' => $dni,
   //                'apellido_paterno' => $row->ApellidoPaterno,
   //                'apellido_materno' => $row->ApellidoMaterno,
   //                'nombres' => $row->Nombres,
   //                'regimen_laboral' => $row->RegimenLaboral,
   //                'horas_totales' => 0,
   //                'turnos_por_dia' => [], // Para agrupar turnos por número de día
   //                'horas_por_turno' => $horasPorTurnoInicial
   //             ];
   //       }

   //       // Calcular horas
   //       $horaInicio = new DateTime($row->HoraInicio);
   //       $horaFin = new DateTime($row->HoraFin);
   //       $diffHoras = ($horaFin->getTimestamp() - $horaInicio->getTimestamp()) / 3600;

   //       // Acumular horas totales
   //       $data[$dni]['horas_totales'] += $diffHoras;

   //       // Guardar en el array de turnos por día (puede haber más de uno por día)
   //       $diaNum = (int) date('j', strtotime($row->Fecha));
   //       $data[$dni]['turnos_por_dia'][$diaNum][] = $row->CodigoTurno;

   //       // Sumar horas por turno
   //       if (array_key_exists($row->CodigoTurno, $data[$dni]['horas_por_turno'])) {
   //             $data[$dni]['horas_por_turno'][$row->CodigoTurno] += $diffHoras;
   //       }
   //    }

   //    // Ahora expandimos las filas para manejar días con múltiples turnos
   //    $finalData = [];

   //    foreach ($data as $medico) {
   //       // Calculamos cuántas filas máximas necesita
   //       $maxRows = 1;
   //       foreach ($mesDia as $dia) {
   //             $diaNum = $dia['dia'];
   //             $cantTurnos = isset($medico['turnos_por_dia'][$diaNum]) ? count($medico['turnos_por_dia'][$diaNum]) : 0;
   //             $maxRows = max($maxRows, $cantTurnos);
   //       }

   //       // Generamos filas para este médico
   //       for ($i = 0; $i < $maxRows; $i++) {
   //             $fila = [
   //                'item' => $i + 1,
   //                'dni' => $medico['dni'],
   //                'apellido_paterno' => $medico['apellido_paterno'],
   //                'apellido_materno' => $medico['apellido_materno'],
   //                'nombres' => $medico['nombres'],
   //                'regimen_laboral' => $medico['regimen_laboral'],
   //                'horas_totales' => $medico['horas_totales'],
   //                'horas_por_turno' => $medico['horas_por_turno'],
   //                'dias' => []
   //             ];

   //             // Rellenar columnas de días
   //             foreach ($mesDia as $dia) {
   //                $diaNum = $dia['dia'];
   //                if (isset($medico['turnos_por_dia'][$diaNum][$i])) {
   //                   $fila['dias'][] = $medico['turnos_por_dia'][$diaNum][$i];
   //                } else {
   //                   $fila['dias'][] = '-';
   //                }
   //             }

   //             $finalData[] = $fila;
   //       }
   //    }

   //    return $finalData;
   // }

   public function formatoreporte($results, $mesDia)
{
    $turnosPosibles = ['M', 'T', 'N', 'GD', 'GN', 'M/T', 'D', 'V', 'L', 'F', 'TC'];
    $data = [];

    foreach ($results as $row) {
        $dni = $row->DNI;

        if (!isset($data[$dni])) {
            $data[$dni] = [
                'dni' => $dni,
                'apellido_paterno' => $row->ApellidoPaterno,
                'apellido_materno' => $row->ApellidoMaterno,
                'nombres' => $row->Nombres,
                'regimen_laboral' => $row->RegimenLaboral,
                'turnos_por_dia' => []
            ];
        }

        // Calcular horas del turno
        $horaInicio = new DateTime($row->HoraInicio);
        $horaFin = new DateTime($row->HoraFin);
        $diffHoras = ($horaFin->getTimestamp() - $horaInicio->getTimestamp()) / 3600;

        // Guardar en la estructura del día
        $diaNum = (int) date('j', strtotime($row->Fecha));
        $data[$dni]['turnos_por_dia'][$diaNum][] = [
            'codigo' => $row->CodigoTurno,
            'horas' => $diffHoras
        ];
    }

    // Expandir filas
    $finalData = [];

    foreach ($data as $medico) {
        // Calcular el número máximo de filas por médico
        $maxRows = 1;
        foreach ($mesDia as $dia) {
            $diaNum = $dia['dia'];
            $cantTurnos = isset($medico['turnos_por_dia'][$diaNum]) ? count($medico['turnos_por_dia'][$diaNum]) : 0;
            $maxRows = max($maxRows, $cantTurnos);
        }

        // Crear filas
        for ($i = 0; $i < $maxRows; $i++) {
            $fila = [
               'index' => $i + 1,
                'dni' => $medico['dni'],
                'apellido_paterno' => $medico['apellido_paterno'],
                'apellido_materno' => $medico['apellido_materno'],
                'nombres' => $medico['nombres'],
                'regimen_laboral' => $medico['regimen_laboral'],
                'dias' => [],
                'horas_por_turno' => array_fill_keys($turnosPosibles, 0),
                'horas_totales' => 0
            ];

            // Recorrer cada día del mes
            foreach ($mesDia as $dia) {
                $diaNum = $dia['dia'];

                if (isset($medico['turnos_por_dia'][$diaNum][$i])) {
                    $turnoData = $medico['turnos_por_dia'][$diaNum][$i];
                    $fila['dias'][] = [
                        'codigo' => $turnoData['codigo'],
                        'horas' => $turnoData['horas']
                    ];

                    // Sumar horas por turno
                    if (array_key_exists($turnoData['codigo'], $fila['horas_por_turno'])) {
                        $fila['horas_por_turno'][$turnoData['codigo']] += $turnoData['horas'];
                    }

                    // Sumar al total de la fila
                    $fila['horas_totales'] += $turnoData['horas'];
                } else {
                    // Día sin turno
                    $fila['dias'][] = [
                        'codigo' => ' ',
                        'horas' => 0
                    ];
                }
            }

            $finalData[] = $fila;
        }
    }

    return $finalData;
}


   public function getProgramacionAsistencial(Request $request){
      // Recibe en el request IdPeriodoProgramacion, IdDepartamento, IdUps

      $results = DB::connection('sigh')
         ->table('ProgramacionMedica as PR')
         ->join('Servicios as SE', 'PR.IdServicio', '=', 'SE.IdServicio')
         ->join('Especialidades as ES', 'ES.IdEspecialidad', '=', 'SE.IdEspecialidad')
         ->join('Ups as UPS', 'UPS.IdUps', '=', 'ES.IdUps')
         ->join('Turnos as TUR', 'TUR.IdTurno', '=', 'PR.IdTurno')
         ->join('Medicos as ME', 'ME.IdMedico', '=', 'PR.IdMedico')
         ->join('Empleados as EM', 'EM.IdEmpleado', '=', 'ME.IdEmpleado')
         ->join('RegimenLaboral as REG', 'REG.IdRegimenLaboral', '=', 'EM.IdRegimenLaboral')
         ->where('PR.IdPeriodoProgramacion', $request->IdPeriodoProgramacion)
         ->where('PR.IdDepartamento', $request->IdDepartamento)
         ->where('UPS.IdUps', $request->IdUps)
         ->where('ES.IdEspecialidad', $request->IdEspecialidad)
         ->where('TUR.IdTipoHorario', 2)
         ->orderBy('PR.Fecha')
         ->select([
            'EM.DNI',
            'EM.ApellidoPaterno',
            'EM.ApellidoMaterno',
            'EM.Nombres',
            'REG.Codigo as RegimenLaboral',
            'PR.Fecha',
            'PR.HoraInicio',
            'PR.HoraFin',
            'PR.IdTurno',
            'TUR.Codigo as CodigoTurno',
            'TUR.Descripcion',
            'TUR.IdTipoHorario'
         ])
         ->get();

      //dd($results, $request->all());

      $query2 = DB::connection('sigh')->table('PeriodoProgramacion')
            ->where('IdPeriodoProgramacion', $request->IdPeriodoProgramacion);
         
      $query3 = DB::connection('sigh')->table('DepartamentosHospital')
            ->where('IdDepartamento', $request->IdDepartamento);
   
      /*
      //Datos para el encabezado 
      año, mes, hospital, categoria, especialiad cmp, rne, departamento, servicio
      // datos de departamento
      apellidos, nombre, dni, celular
      */
     $encabezado = (object)[
         'anio' => $query2->first()->Anio,
         'mes' => $query2->first()->Mes,
         'departamento' => $query3->first()->Nombre,
         'servicio' => 'Servicio ups',
         'hospital' => Parametro::where('Codigo', 'NOMBRE')->first()->ValorTexto,
         'categoria' => Parametro::where('Codigo', 'CATEGORIA_EESS')->first()->ValorTexto,
         'especialidad' => 'ESPECIALIDAD',
         'cmp' => 'cmp dato',
         'rne' => 'rne dato',
         'apellidos' => auth()->user()->ApellidoPaterno . ' ' . auth()->user()->ApellidoMaterno,
         'nombres' => auth()->user()->Nombres,
         'dni' => auth()->user()->DNI,
         'celular' => auth()->user()->telefono,
      ];

      $mesDias = $this->getMesDias($encabezado->anio, $encabezado->mes);
      
      $data = $this->formatoreporte($results, $mesDias);
      //dd($data);
      $total_horas = 0;
      foreach ($data as $row) {
          $total_horas += $row['horas_totales'];
      }

      return [
         'encabezado' => $encabezado,
         'data' => $data,
         'mesDias' => $mesDias,
         'total_horas' => $total_horas
      ];
   }


   public function programacionAsistencialExcel(Request $request){

      $dataoriginal = $this->getProgramacionAsistencial($request);
      $data = $dataoriginal['data'];
      $dataEncabezado = $dataoriginal['encabezado'];
      $mesDias = $dataoriginal['mesDias'];
      $total_horas = $dataoriginal['total_horas'];
      //dd($mesDias);
      //dd($dataEncabezado);
      return Excel::download(new ProgramacionAsistencial($dataEncabezado, $data, $mesDias, $total_horas), 'ProgramacionAsistencial2025.xlsx');

   }

}
