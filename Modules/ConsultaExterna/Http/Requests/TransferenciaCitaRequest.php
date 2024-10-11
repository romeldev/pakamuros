<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\Cita;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class TransferenciaCitaRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {   

        $rules = [

        ];


        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validaRequisitosReProgramacion($validator);
                $this->validaCruceCita($validator);
                $this->validarCitaUnicaEnElDia($validator);

            });
        }
    }

    public function validaRequisitosReProgramacion($validator){

        $cita = $this->cita;
        if (!$cita['EstadoFecha']   || !$cita['EstadoEspecialidad'] 
                                    || !$cita['EstadoCodigoServicioRenaes']  
                                    || !$cita['EstadoTiempoPromedioAtencion']  
                                    || $cita['FechaEgreso'] 
                                    || $cita['Triaje']) {
            
            $validator->errors()->add('reprogramacion', 'Cita no cumple con requisitos de reprogramación');
            return false;
        }
        return true;
    }

    public function validaCruceCita($validator){

        $cita = $this->cita;
        $cupo = $this->cupo;

        $fechaCita = Carbon::parse($cupo['Fecha']);
        $citas = Cita::whereDate('Fecha', $fechaCita->format('Y-m-d'))
            ->where('IdPaciente', $cita['IdPaciente'])
            ->where('IdCita','<>',$cita['IdCita'])
            ->get();

        $fechaInicio = Carbon::parse($cupo['Fecha'].' '.$cupo['HoraInicio']);
        $fechaFin = Carbon::parse($cupo['Fecha'].' '.$cupo['HoraFin']);

        $citasCruce = $citas->filter(function($cita) use ($fechaInicio, $fechaFin) {
            $fechaInicioCita = $cita->FechaInicio;
            $fechaFinCita = $cita->FechaFin;
            return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
        });

        if($citasCruce->count() > 0) {
            $validator->errors()->add('reprogramacion', 'Ya tiene cita que se cruza con este horario');
            return false;
        }
            
        return true;
    }

    public function validarCitaUnicaEnElDia($validator)
    {   
        $cita = $this->cita;
        $cupo = $this->cupo;

        $fechaCita = Carbon::parse($cupo['Fecha']);
        $citas = Cita::whereDate('Fecha', $fechaCita->format('Y-m-d'))
            ->where('IdServicio', $cupo['IdServicio'])
            ->where('IdPaciente', $cita['IdPaciente'])
            ->where('IdCita','<>',$cita['IdCita'])
            ->get();

        if($citas->count()>0) {
            $validator->errors()->add('reprogramacion', 'El paciente ya tiene una cita para el servicio en este día');
            return false;
        }
        return true;
    }
}
