<?php

namespace Modules\Programacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Programacion\Models\ProgramacionMedica;
use Carbon\Carbon;
use Modules\Programacion\Models\Consultorio;
use Modules\Programacion\Models\Medico;

class ProgramacionMedicaRequest extends FormRequest
{

    public $programacionMedica;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    public function rules()
    {
        $this->programacionMedica= $this->route('programacionMedica'); 
        
        $rules = [
            'IdProgramacion' => 'nullable|integer',
            // 'IdMedico' => 'required|exists:Medicos,IdMedico',
            // 'IdDepartamento'=> 'required|exists:DepartamentosHospital,IdDepartamento',
            // 'IdPeriodoProgramacion'=> 'required|exists:PeriodoProgramacion,IdPeriodoProgramacion',
            // 'IdEspecialidad'=> 'required|exists:Especialidades,IdEspecialidad',
            // 'IdServicio'=> 'required|exists:Servicios,IdServicio',
            // 'IdTipoServicio'=>'required|exists:TiposServicio,IdTipoServicio',
            // 'IdTurno'=> 'required|exists:Turnos,IdTurno',
            // 'IdTipoProgramacion'=>'',
            'IdMedico' => 'required',
            'IdDepartamento'=> 'required',
            'IdPeriodoProgramacion'=> 'required',
            'IdEspecialidad'=> 'required',
            'IdServicio'=> 'required',
            'IdTipoServicio'=>'required',
            'IdTurno'=> 'required',
            'IdTipoProgramacion'=>'',
            // Fecha: null,
            'HoraInicio'=> 'required',
            'HoraFin'=> 'required',
            'Descripcion'=> 'nullable|string',
            'FechaReg'=>'required|date',
            'TiempoPromedioAtencion'=> 'required|integer',
            'HoraFinProgramacion'=> 'required',
            'Fechas' => 'required|array|min:1',
            'Fechas.*' => 'date|date_format:Y-m-d|after_or_equal:today'
        ]; 
        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

     public function withValidator($validator)
      {
          if( !$validator->fails() ) {
              $validator->after(function ($validator) {
                  foreach($this->Fechas as $key => $fecha){
                     $programacionExistente=$this->programacionExiste($fecha,$this->HoraInicio,$this->HoraFin,$this->IdServicio,$this->IdMedico);                     
                     if($programacionExistente){ 
                       // dd($programacionExistente);
                        $medico=Medico::find($programacionExistente->IdMedico);
                        $consultorio=Consultorio::find($programacionExistente->IdServicio);

                        $validator->errors()->add("Fechas.{$key}", "El consultorio ".$consultorio->Nombre." ya tiene programado al médico ".$medico->DatoMedico." en el dia ".Carbon::parse($fecha)->format('d'));
                     }                    
                   }
              });
          }
      }

    private function programacionExiste($fecha, $horaInicio, $horaFin, $idServcio,$idMedico)
      {  
        $fechaFormateada = date('Y-m-d', strtotime($fecha)); 
        $horaInicio= Carbon::parse($horaInicio);
        $horaFin= Carbon::parse($horaFin);
        
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
              ->where('IdServicio', $idServcio)
              ->where('IdMedico', $idMedico)
               ->where(
                    function ($query) use ($horaInicio, $horaFin) {                       
                        $query->whereBetween('HoraInicio', [
                            $horaInicio->copy()->addMinute(1)->format('H:i'),
                            $horaFin->copy()->addMinute(-1)->format('H:i')
                        ])
                         ->orWhereBetween('HoraFin', [                        
                            $horaInicio->copy()->addMinute(1)->format('H:i'),
                            $horaFin->copy()->addMinute(-1)->format('H:i')
                         ])
                        ;
                    }
                )
               ->orWhere(
                    function ($query) use ($horaInicio, $horaFin) {                       
                        $query->where('HoraInicio', $horaInicio->copy()->addMinute(0)->format('H:i'));
                        $query->where('horaFin', $horaFin->copy()->addMinute(0)->format('H:i'));
                    }
                )
              ->first();         
         return $programacionExistente;
      }

//     public function validarHoraInicioFin($validator)
//     {
//         $citas = Cita::whereDate('Fecha', $this->FechaIngreso)
//             ->where('IdServicio', $this->IdServicioIngreso)
//             ->where('IdMedico', $this->IdMedicoIngreso)
//             ->when($this->admision && $this->admision->Cita->IdCita, function($query, $value) {
//                 return $query->where('IdCita', '<>', $value);
//             })
//             ->get();

//         $fechaInicio = Carbon::parse($this->FechaIngreso.' '.$this->HoraInicio);
//         $fechaFin = Carbon::parse($this->FechaIngreso.' '.$this->HoraFin);

//         $citasCruce = $citas->filter(function($cita) use ($fechaInicio, $fechaFin) {
//             $fechaInicioCita = $cita->FechaInicio;
//             $fechaFinCita = $cita->FechaFin;
//             return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
//         });

//         if($citasCruce->count()>0) {
//             $nroCitas = $citasCruce->count();
//             $message = "La hora de inicio y/o fin se cruza con ({$nroCitas}) citas";
//             $validator->errors()->add('FechaIngreso', $message);
//             return false;
//         }
//         return true;
//     }



}
