<?php

namespace Modules\Programacion\Http\Requests;

use App\SIGH\Models\Common\Cita;
use Modules\Programacion\Models\ProgramacionMedica;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Programacion\Models\Consultorio;
use Modules\Programacion\Models\Medico;

class ReprogramacionMedicaRequest extends FormRequest
{
    public $programacionMedica;

    public function authorize()
    {
        return true;
    }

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

                if(!$this->validaCitasProgramadas($validator)) return;
                if(!$this->validaMismoRangoDeTiempo($validator)) return;
                if(!$this->validaMismoPromedioDeAtencion($validator)) return;
                if(!$this->validaFechaHoraReprogramacion($validator)) return;
                if(!$this->validaCruceConsultorioYMedico($validator)) return;
                
                
            });
        }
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

    public function validaCitasProgramadas($validator){

        $citas      = $this->programacionMedica->citas;
        $progFecha  =   Carbon::parse($this->programacionMedica->Fecha)->format('Y-m-d');
        $reproFecha =  Carbon::parse($this->Fechas[0])->format('Y-m-d');

        $mensaje = "";

        $validaTriaje =  $progFecha != $reproFecha;

        foreach ($citas as $cita ) {
            $atencion = $cita->atencion;
            $atencionCe = $atencion->atencionCe;
            $ordenLab = Orden::where('id_atencion', $atencion->IdCuentaAtencion)->first();
      
            if ($validaTriaje && $atencionCe && $atencionCe->TriajeFecha) {                      
                $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' tiene registrado triaje';
                break;                                                
                
            } else  if ($atencion && $atencion->FechaEgreso) {
                $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' ya registro su atención';
                break;  
              
            } else if ($ordenLab && $ordenLab->IdOrdenLaboratorio) {
                $mensaje='La cuenta '.$atencion->IdCuentaAtencion.' ha registrado una orden de laboratorio';
                break;
             } 
        }
    
        if (!empty($mensaje)) {
            $validator->errors()->add("Consumos", $mensaje);
            return false;
        }

        return true;
    }

    public function validaMismoRangoDeTiempo($validator){

        $NhorasAnt = Carbon::parse($this->programacionMedica->HoraFin)->diff(Carbon::parse($this->programacionMedica->HoraInicio));
        $NHorasAct = Carbon::parse($this->HoraFin)->diff(Carbon::parse($this->HoraInicio)); 

        if ($NhorasAnt->h == $NHorasAct->h && $NhorasAnt->i == $NHorasAct->i) return true;
        else {
            $validator->errors()->add("HoraInicio", "Existe una diferencia de tiempos al momento de reprogramar");
            return false;
        } 
    }

    public function validaMismoPromedioDeAtencion($validator){

        if ($this->TiempoPromedioAtencion != $this->programacionMedica->TiempoPromedioAtencion){
            $validator->errors()->add("TiempoPromedioAtencion", "En el consultorio que desea reprogramar el tiempo de " . $this->TiempoPromedioAtencion . " min no es igual al consultorio inicial");
            return false;
        }
        return true;
    }

    public function validaFechaHoraReprogramacion($validator){

        $fechaProg=Carbon::parse($this->programacionMedica->Fecha)->format('Y-m-d');
        //$fechaHoraProg=$fechaProg.' '.$this->programacionMedica->HoraInicio. ':00';
        $fechaHoraFinProg = $fechaProg.' '.$this->programacionMedica->HoraFin. ':00';

        if (!Carbon::parse($fechaHoraFinProg)->gte(Carbon::now())){ //>=
            $validator->errors()->add("Fechas.{$this->programacionMedica->Fecha}", "Una programación con fecha " . Carbon::parse($this->programacionMedica->Fecha)->format('d-m-Y') . " ya no es posible reprogramar");
            return false;
        }

        return true;
    }

    public function validaCruceConsultorioYMedico($validator){

        $success = true;
        foreach ($this->Fechas as $key => $fecha) {
            $consultorioProgramado = $this->consultorioProgramado($fecha, $this->HoraInicio, $this->HoraFin, $this->IdServicio, $this->IdProgramacion, $this->IdTurno);
            $medicoProgramado = $this->medicoProgramado($fecha, $this->HoraInicio, $this->HoraFin, $this->IdMedico, $this->IdProgramacion, $this->IdTurno);
            if ($consultorioProgramado) {
                $consultorio = Consultorio::find($consultorioProgramado->IdServicio);
                $validator->errors()->add("Fechas.{$key}", "El consultorio " . $consultorio->Nombre . " ya tiene programación en el dia " . Carbon::parse($fecha)->format('d'));
                $success = false;
                break;
            }
            if ($medicoProgramado) {
                $medico = Medico::find($medicoProgramado->IdMedico);
                $validator->errors()->add("Fechas.{$key}", "El médico " . $medico->DatoMedico . " ya tiene programación en el dia " . Carbon::parse($fecha)->format('d'));
                $success = false;
                break;
            }
        }
        
        return $success;
    }

    private function consultorioProgramado($fecha, $horaInicio, $horaFin, $idServcio, $idProgramacion, $idTurno)
    {
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $horaInicio = Carbon::parse($horaInicio);
        $horaFin = Carbon::parse($horaFin);

        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdServicio', $idServcio)
            ->where('IdProgramacion', '<>', $idProgramacion)
            ->get();

        $programacion = $programacionExistente->first(function($prog) use($horaInicio,$horaFin){
            $progInicio    = Carbon::parse($prog->HoraInicio);
            $progFin       = Carbon::parse($prog->HoraFin);
            return $horaInicio->between($progInicio, $progFin->addMinutes(-1)) || $horaFin->between($progInicio->addMinutes(1), $progFin)
            || $progInicio->between($horaInicio, $horaFin->addMinutes(-1)) || $progFin->between($horaInicio->addMinutes(1), $horaFin);
        });

        return $programacion; 

    }

    private function medicoProgramado($fecha, $horaInicio, $horaFin, $idMedico, $idProgramacion, $idTurno)
    {
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $horaInicio = Carbon::parse($horaInicio);
        $horaFin = Carbon::parse($horaFin);

        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdMedico', $idMedico)
            ->where('IdProgramacion', '<>', $idProgramacion)
            ->get(); // agreagdo

            $programacion = $programacionExistente->first(function($prog) use($horaInicio,$horaFin){
                $progInicio    = Carbon::parse($prog->HoraInicio);
                $progFin       = Carbon::parse($prog->HoraFin);
                return $horaInicio->between($progInicio, $progFin->addMinutes(-1)) || $horaFin->between($progInicio->addMinutes(1), $progFin)
                        || $progInicio->between($horaInicio, $horaFin->addMinutes(-1)) || $progFin->between($horaInicio->addMinutes(1), $horaFin);
            });
            return $programacion;
    }
}
