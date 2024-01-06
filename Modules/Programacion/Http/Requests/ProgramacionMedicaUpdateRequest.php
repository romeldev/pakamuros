<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class ProgramacionMedicaRequest extends FormRequest
{
    public $admision;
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
        $this->admision = $this->route('admision');

        $rules = [
            'IdProgramacion' => 'required',
            'IdMedico' => 'required|exists:medicos,IdMedico',
            // IdDepartamento: null,
            // Fecha: null,
            // HoraInicio: null,
            // HoraFin: null,    
            // IdTipoProgramacion:1, 
            // IdPeriodoProgramacion: null,
            // Descripcion:null,
            // IdTurno:null,
            // IdEspecialidad:null,
            // FechaReg:null,        
            // TiempoPromedioAtencion: null,
            // IdServicio: null,        
            // HoraFinProgramacion:null,
            
            // IdEstadoRegistroProgramacion: null,                
            // IdUps: null,
            // IdTipoServicio:null,
            'Fechas' => 'required|array|max:1',
            'Fechas.*' => 'date|before_or_equal:now'
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {


                foreach($this->Fechas as $key => $fecha){
                    dd($fecha, $this->IdServicio, $this->IdMedico);
                    // lgica de validacion por cada fecha

                    $validator->errors()->add("Fechas.{$key}", "Ya existe una progrmacion en la fecha "+$fecha);

                }

            });
        }
    }



    public function validarHoraInicioFin($validator)
    {
        $citas = Cita::whereDate('Fecha', $this->FechaIngreso)
            ->where('IdServicio', $this->IdServicioIngreso)
            ->where('IdMedico', $this->IdMedicoIngreso)
            ->when($this->admision && $this->admision->Cita->IdCita, function($query, $value) {
                return $query->where('IdCita', '<>', $value);
            })
            ->get();

        $fechaInicio = Carbon::parse($this->FechaIngreso.' '.$this->HoraInicio);
        $fechaFin = Carbon::parse($this->FechaIngreso.' '.$this->HoraFin);

        $citasCruce = $citas->filter(function($cita) use ($fechaInicio, $fechaFin) {
            $fechaInicioCita = $cita->FechaInicio;
            $fechaFinCita = $cita->FechaFin;
            return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
        });

        if($citasCruce->count()>0) {
            $nroCitas = $citasCruce->count();
            $message = "La hora de inicio y/o fin se cruza con ({$nroCitas}) citas";
            $validator->errors()->add('FechaIngreso', $message);
            return false;
        }
        return true;
    }
}
