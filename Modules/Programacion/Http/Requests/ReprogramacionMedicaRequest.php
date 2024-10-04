<?php

namespace Modules\Programacion\Http\Requests;

use App\Models\OrdenLaboratorio;
use Modules\Programacion\Models\ProgramacionMedica;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\FarmMovimientoVenta;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Programacion\Models\Consultorio;
use Modules\Programacion\Models\Medico;

class ReprogramacionMedicaRequest extends FormRequest
{
    public $programacionMedica;
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $this->programacionMedica = $this->route('programacionMedica');

        $rules = [
            'IdProgramacion' => 'required|integer',
            // 'IdMedico' => 'required|exists:Medicos,IdMedico',
            // 'IdDepartamento'=> 'required|exists:DepartamentosHospital,IdDepartamento',
            // 'IdPeriodoProgramacion'=> 'required|exists:PeriodoProgramacion,IdPeriodoProgramacion',
            // 'IdEspecialidad'=> 'required|exists:Especialidades,IdEspecialidad',
            // 'IdServicio'=> 'required|exists:Servicios,IdServicio',
            // 'IdTipoServicio'=>'required|exists:TiposServicio,IdTipoServicio',
            // 'IdTurno'=> 'required|exists:Turnos,IdTurno',
            // 'IdTipoProgramacion'=>'',
            'IdMedico' => 'required',
            'IdDepartamento' => 'required',
            'IdPeriodoProgramacion' => 'required',
            'IdEspecialidad' => 'required',
            'IdServicio' => 'required',
            'IdTipoServicio' => 'required',
            'IdTurno' => 'required',
            'IdTipoProgramacion' => '',
            // Fecha: null,
            'HoraInicio' => 'required',
            'HoraFin' => 'required',
            'Descripcion' => 'nullable|string',
            'Color' => 'nullable|integer',
            'FechaReg' => 'required|date',
            'TiempoPromedioAtencion' => 'required|integer',
            'HoraFinProgramacion' => 'required',
            'Fechas' => 'required|array|max:1',
            'Fechas.*' => 'date|date_format:Y-m-d|after_or_equal:today'
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if (!$validator->fails()) {
            $validator->after(function ($validator) {
                $citas = $this->programacionMedica->citas;
                $consumos = 0;
                $mensaje='';
                $errors = [];

                $progFechaHoraFin =   Carbon::parse($this->programacionMedica->Fecha.' '.$this->programacionMedica->HoraFin);
                $reproFechaHoraInicio =  Carbon::parse($this->Fechas[0].' '.$this->HoraInicio);
                $validaTriaje = $reproFechaHoraInicio->gte($progFechaHoraFin);  // >=
                foreach ($citas as $cita ) {

                    if($consumos>0) break;
                    $atencion = $cita->atencion;
                    $atencionCe = $atencion->atencionCe;
                    $ordenLab = Orden::where('id_atencion', $atencion->IdCuentaAtencion)->first();
                   // $ordenBien = FactOrdenBien::where('idCuentaAtencion', $atencion->IdCuentaAtencion)->first();
                   // $movVentas = FarmMovimientoVenta::where('idCuentaAtencion', $atencion->IdCuentaAtencion)->first();                    
                    //dd($movVentas->toArray());                    
                    if ($validaTriaje && $atencionCe && $atencionCe->TriajeFecha) {  
                        $consumos = 1;                       
                        $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' tiene registrado triaje';                                                
                        
                    } else  if ($atencion && $atencion->FechaEgreso) {
                        $consumos = 2;
                        $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' ya registro su atención';  
                      
                    } else if ($ordenLab && $ordenLab->IdOrdenLaboratorio) {
                        $consumos = 3;
                        $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' ha registrado una orden de laboratorio';
                       
                     } 
                     //else if (($ordenBien!==null && $ordenBien->idEstadoFacturacion<>5)|| ($ordenBien!==null && $ordenBien->idEstadoFacturacion<>6)||($ordenBien!==null && $ordenBien->idEstadoFacturacion<>9)) {
                    //     $consumos = 4;
                    //     $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' tiene consumos en farmacia';
                        
                    // } else if ($movVentas && $movVentas->movNumero) {
                    //     $farmMovimiento=FarmMovimiento::where('MovNumero',$movVentas->movNumero)
                    //                                    ->where('MovTipo',$movVentas->movTipo)->first();
                    //     if($farmMovimiento!==null && $farmMovimiento->idEstadoMovimiento<>0){
                    //         $consumos = 5;
                    //         $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' tiene consumos en farmacia';
                            
                    //     }                        
                    // }
                }
            
                if ($consumos >0) {
                    $validator->errors()->add("Consumos", $mensaje);
                } else {
                    
                     $NhorasAnt = Carbon::parse($this->programacionMedica->HoraFin)->diff(Carbon::parse($this->programacionMedica->HoraInicio));
                     $NHorasAct = Carbon::parse($this->HoraFin)->diff(Carbon::parse($this->HoraInicio));

                     if ($NhorasAnt->h == $NHorasAct->h && $NhorasAnt->i == $NHorasAct->i) { //compara propiedades ->h Horas yu ->i minutos 
                         if ($this->TiempoPromedioAtencion == $this->programacionMedica->TiempoPromedioAtencion) {
                            $fechaProg=Carbon::parse($this->programacionMedica->Fecha)->format('Y-m-d');
                            $fechaHoraProg=$fechaProg.' '.$this->programacionMedica->HoraInicio. ':00';
                            $fechaHoraFinProg = $fechaProg.' '.$this->programacionMedica->HoraFin. ':00';
                             if (Carbon::parse($fechaHoraFinProg)->gte(Carbon::now())) { //valida mayor o igual a la fecha actual
                                 foreach ($this->Fechas as $key => $fecha) {
                                     $consultorioProgramado = $this->consultorioProgramado($fecha, $this->HoraInicio, $this->HoraFin, $this->IdServicio, $this->IdProgramacion, $this->IdTurno);
                                     $medicoProgramado = $this->medicoProgramado($fecha, $this->HoraInicio, $this->HoraFin, $this->IdMedico, $this->IdProgramacion, $this->IdTurno);
                                     if ($consultorioProgramado) {
                                         $consultorio = Consultorio::find($consultorioProgramado->IdServicio);
                                         $validator->errors()->add("Fechas.{$key}", "El consultorio " . $consultorio->Nombre . " ya tiene programación en el dia " . Carbon::parse($fecha)->format('d'));
                                     }
                                     if ($medicoProgramado) {
                                         $medico = Medico::find($medicoProgramado->IdMedico);
                                         $validator->errors()->add("Fechas.{$key}", "El médico " . $medico->DatoMedico . " ya tiene programación en el dia " . Carbon::parse($fecha)->format('d'));
                                     }
                                 }
                             } else {
                                 $validator->errors()->add("Fechas.{$this->programacionMedica->Fecha}", "Una programación con fecha " . Carbon::parse($this->programacionMedica->Fecha)->format('d-m-Y') . " ya no es posible reprogramar");
                             }
                         } else {
                             $validator->errors()->add("TiempoPromedioAtencion", "En el consultorio que desea reprogramar el tiempo de " . $this->TiempoPromedioAtencion . " min no es igual al consultorio inicial");
                         }
                     } else {
                         $validator->errors()->add("HoraInicio", "Existe una diferencia de tiempos al momento de reprogramar");
                     }
                }
            });
        }
    }

    private function consultorioProgramado($fecha, $horaInicio, $horaFin, $idServcio, $idProgramacion, $idTurno)
    {
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $horaInicio = Carbon::parse($horaInicio);
        $horaFin = Carbon::parse($horaFin);

        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdServicio', $idServcio)
            ->where('IdProgramacion', '<>', $idProgramacion)
            ->where('IdTurno', $idTurno) // agregado
            ->get(); //agregado

        $programacion = $programacionExistente->first(function($prog) use($horaInicio,$horaFin){
            $progInicio    = Carbon::parse($prog->HoraInicio);
            $progFin       = Carbon::parse($prog->HoraFin);
            return $horaInicio->between($progInicio, $progFin->addMinutes(-1)) || $horaFin->between($progInicio->addMinutes(1), $progFin)
            || $progInicio->between($horaInicio, $horaFin->addMinutes(-1)) || $progFin->between($horaInicio->addMinutes(1), $horaFin);
        });

        return $programacion; 
            /*->where(
                function ($query) use ($horaInicio, $horaFin) {
                    $query->whereBetween('HoraInicio', [
                        $horaInicio->copy()->addMinute(1)->format('H:i'),
                        $horaFin->copy()->addMinute(-1)->format('H:i')
                    ])
                        ->orWhereBetween('HoraFin', [
                            $horaInicio->copy()->addMinute(1)->format('H:i'),
                            $horaFin->copy()->addMinute(-1)->format('H:i')
                        ]);
                }
            )
            ->orWhereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdServicio', $idServcio)
            ->where('IdProgramacion', '<>', $idProgramacion)
            ->where('IdTurno', $idTurno)
            ->where(
                function ($query) use ($horaInicio, $horaFin) {
                    $query->where('HoraInicio', $horaInicio->copy()->addMinute(0)->format('H:i'));
                    $query->where('horaFin', $horaFin->copy()->addMinute(0)->format('H:i'));
                }
            )
            ->first();*/
        //->toSql();
        //return $programacionExistente;
    }

    private function medicoProgramado($fecha, $horaInicio, $horaFin, $idMedico, $idProgramacion, $idTurno)
    {
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $horaInicio = Carbon::parse($horaInicio);
        $horaFin = Carbon::parse($horaFin);

        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdMedico', $idMedico)
            ->where('IdProgramacion', '<>', $idProgramacion)
            ->where('IdTurno', $idTurno) // agregado
            ->get(); // agreagdo

            $programacion = $programacionExistente->first(function($prog) use($horaInicio,$horaFin){
                $progInicio    = Carbon::parse($prog->HoraInicio);
                $progFin       = Carbon::parse($prog->HoraFin);
                return $horaInicio->between($progInicio, $progFin->addMinutes(-1)) || $horaFin->between($progInicio->addMinutes(1), $progFin)
                        || $progInicio->between($horaInicio, $horaFin->addMinutes(-1)) || $progFin->between($horaInicio->addMinutes(1), $horaFin);
            });
            return $programacion;
            /*->where(
                function ($query) use ($horaInicio, $horaFin) {
                    $query->whereBetween('HoraInicio', [
                        $horaInicio->copy()->addMinute(1)->format('H:i'),
                        $horaFin->copy()->addMinute(-1)->format('H:i')
                    ])
                        ->orWhereBetween('HoraFin', [
                            $horaInicio->copy()->addMinute(1)->format('H:i'),
                            $horaFin->copy()->addMinute(-1)->format('H:i')
                        ]);
                }
            )
            ->orWhereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdMedico', $idMedico)
            ->where('IdProgramacion', '<>', $idProgramacion)
            ->where('IdTurno', $idTurno)
            ->where(
                function ($query) use ($horaInicio, $horaFin) {
                    $query->where('HoraInicio', $horaInicio->copy()->addMinute(0)->format('H:i'));
                    $query->where('horaFin', $horaFin->copy()->addMinute(0)->format('H:i'));
                }
            )
            ->first();
        //->toSql();
        //dd($programacionExistente);
        return $programacionExistente;*/
    }


    public function validarHoraInicioFin($validator)
    {
        $citas = Cita::whereDate('Fecha', $this->FechaIngreso)
            ->where('IdServicio', $this->IdServicioIngreso)
            ->where('IdMedico', $this->IdMedicoIngreso)
            ->when($this->admision && $this->admision->Cita->IdCita, function ($query, $value) {
                return $query->where('IdCita', '<>', $value);
            })
            ->get();

        $fechaInicio = Carbon::parse($this->FechaIngreso . ' ' . $this->HoraInicio);
        $fechaFin = Carbon::parse($this->FechaIngreso . ' ' . $this->HoraFin);

        $citasCruce = $citas->filter(function ($cita) use ($fechaInicio, $fechaFin) {
            $fechaInicioCita = $cita->FechaInicio;
            $fechaFinCita = $cita->FechaFin;
            return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
        });

        if ($citasCruce->count() > 0) {
            $nroCitas = $citasCruce->count();
            $message = "La hora de inicio y/o fin se cruza con ({$nroCitas}) citas";
            $validator->errors()->add('FechaIngreso', $message);
            return false;
        }
        return true;
    }
}
