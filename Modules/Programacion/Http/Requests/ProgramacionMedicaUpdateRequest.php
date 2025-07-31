<?php

namespace Modules\Programacion\Http\Requests;

use Modules\Programacion\Models\ProgramacionMedica;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Programacion\Models\Consultorio;
use Modules\Programacion\Models\Medico;

class ProgramacionMedicaUpdateRequest extends FormRequest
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
        $this->programacionMedica= $this->route('programacionMedica'); 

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
            'IdDepartamento'=> 'required',
            'IdPeriodoProgramacion'=> 'required',
            'IdEspecialidad'=> 'required',
            'IdServicio'=> 'required',
           // 'IdTipoServicio'=>'required',
            'IdTurno'=> 'required',
            'IdTipoProgramacion'=>'',
            // Fecha: null,
            'HoraInicio'=> 'required',
            'HoraFin'=> 'required',
            'Descripcion'=> 'nullable|string',
            'FechaReg'=>'required|date',
            'TiempoPromedioAtencion'=> 'required|integer',
            'HoraFinProgramacion'=> 'required',
            'Fechas' => 'required|array|max:1',
            'Fechas.*' => 'date|date_format:Y-m-d|after_or_equal:today',
            //nuevo campo
            'IdActividad' => 'required|integer',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'IdActividad.required' => 'El campo actividad es obligatorio.' 
        ];
    }

    public function withValidator($validator)
      {
          if( !$validator->fails() ) {
              $validator->after(function ($validator) {
                  foreach($this->Fechas as $key => $fecha){
                     $consultorioProgramado=$this->consultorioProgramado($fecha,$this->HoraInicio,$this->HoraFin,$this->IdServicio,$this->IdProgramacion);                     
                     $medicoProgramado=$this->medicoProgramado($fecha,$this->HoraInicio,$this->HoraFin,$this->IdMedico,$this->IdProgramacion);                     
                     if($consultorioProgramado){ 
                        //dd($programacionExistente);                        
                        $consultorio=Consultorio::find($consultorioProgramado->IdServicio);                        
                        $validator->errors()->add("Fechas.{$key}", "El consultorio ".$consultorio->Nombre." ya tiene programación en el dia ".Carbon::parse($fecha)->format('d'));
                     }                      
                     if($medicoProgramado){
                        $medico=Medico::find($medicoProgramado->IdMedico);
                        $validator->errors()->add("Fechas.{$key}", "El médico ".$medico->DatoMedico." ya tiene programación en el dia ".Carbon::parse($fecha)->format('d'));
                     }
                   }
              });
          }
      }

      private function consultorioProgramado($fecha, $horaInicio, $horaFin, $idServcio,$idProgramacion)
      {  
        $fechaFormateada = date('Y-m-d', strtotime($fecha)); 
        $horaInicio= Carbon::parse($horaInicio);
        $horaFin= Carbon::parse($horaFin);
        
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
               /*->where(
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
                /*->orWhereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
                ->where('IdServicio', $idServcio)               
                ->where(     
                     function ($query) use ($horaInicio, $horaFin) {  
                         $query->where('HoraInicio', $horaInicio->copy()->addMinute(0)->format('H:i'));
                         $query->where('horaFin', $horaFin->copy()->addMinute(0)->format('H:i'));
                     }
                 )*/
              //->first();         
             // ->toSql();
         //return $programacionExistente;
      }

      private function medicoProgramado($fecha, $horaInicio, $horaFin, $idMedico,$idProgramacion)
      {  
        $fechaFormateada = date('Y-m-d', strtotime($fecha)); 
        $horaInicio= Carbon::parse($horaInicio);
        $horaFin= Carbon::parse($horaFin);
        
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
              ->where('IdMedico', $idMedico) 
              ->where('IdProgramacion', '<>', $idProgramacion)
              ->get();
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
                         ])
                        ;
                    }
                ) 
                /*->orWhereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
                ->where('IdMedico', $idMedico)               
                ->where(     
                     function ($query) use ($horaInicio, $horaFin) {  
                         $query->where('HoraInicio', $horaInicio->copy()->addMinute(0)->format('H:i'));
                         $query->where('horaFin', $horaFin->copy()->addMinute(0)->format('H:i'));
                     }
                 )    */           
              //->first();         
             // ->toSql();
         //return $programacionExistente;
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
