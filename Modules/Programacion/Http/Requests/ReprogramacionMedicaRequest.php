<?php

namespace Modules\Programacion\Http\Requests;

use Modules\Programacion\Models\ProgramacionMedica;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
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
            'IdTipoServicio'=>'required',
            'IdTurno'=> 'required',
            'IdTipoProgramacion'=>'',
            // Fecha: null,
            'HoraInicio'=> 'required',
            'HoraFin'=> 'required',
            'Descripcion'=> 'nullable|string',
            'Color'=> 'nullable|integer',
            'FechaReg'=>'required|date',
            'TiempoPromedioAtencion'=> 'required|integer',
            'HoraFinProgramacion'=> 'required',
            'Fechas' => 'required|array|max:1',
            'Fechas.*' => 'date|date_format:Y-m-d|after_or_equal:today'
        ];

        return $rules;
    }

    public function withValidator($validator)
      {
          if( !$validator->fails() ) {
              $validator->after(function ($validator) {    
                
                $NhorasAnt=Carbon::parse($this->programacionMedica->HoraFin)->diff(Carbon::parse($this->programacionMedica->HoraInicio));
                $NHorasAct=Carbon::parse($this->HoraFin)->diff(Carbon::parse($this->HoraInicio));
                //dd($NhorasAnt->h);
                //dd($NhorasAnt, $NHorasAct);
                if($NhorasAnt->h == $NHorasAct->h && $NhorasAnt->i == $NHorasAct->i){//compara propiedades ->h Horas yu ->i minutos 
                    if($this->TiempoPromedioAtencion==$this->programacionMedica->TiempoPromedioAtencion){
                        if(Carbon::parse($this->programacionMedica->Fecha)->gte(Carbon::now())){//valida mayor o igual a la fecha actual
                            foreach($this->Fechas as $key => $fecha){                    
                                $consultorioProgramado=$this->consultorioProgramado($fecha,$this->HoraInicio,$this->HoraFin,$this->IdServicio,$this->IdProgramacion,$this->IdTurno);                                       
                                $medicoProgramado=$this->medicoProgramado($fecha,$this->HoraInicio,$this->HoraFin,$this->IdMedico,$this->IdProgramacion,$this->IdTurno);                                                           
                                if($consultorioProgramado){                                          
                                   $consultorio=Consultorio::find($consultorioProgramado->IdServicio);                        
                                   $validator->errors()->add("Fechas.{$key}", "El consultorio ".$consultorio->Nombre." ya tiene programación en el dia ".Carbon::parse($fecha)->format('d'));
                                }                      
                                if($medicoProgramado){
                                   $medico=Medico::find($medicoProgramado->IdMedico);
                                   $validator->errors()->add("Fechas.{$key}", "El médico ".$medico->DatoMedico." ya tiene programación en el dia ".Carbon::parse($fecha)->format('d'));
                                }
                              }
                        }else{
                            $validator->errors()->add("Fechas.{$this->programacionMedica->Fecha}","Una programación con fecha ".Carbon::parse($this->programacionMedica->Fecha)->format('d-m-Y')." ya no es posible reprogramar");
                        }
                    }else{
                        $validator->errors()->add("TiempoPromedioAtencion","En el consultorio que desea reprogramar el tiempo de ".$this->TiempoPromedioAtencion." min no es igual al consultorio inicial");
                    }

                }else{
                    $validator->errors()->add("HoraInicio","Existe una diferencia de tiempos al momento de reprogramar");
                }
                
              });
          }
      }

      private function consultorioProgramado($fecha, $horaInicio, $horaFin, $idServcio,$idProgramacion, $idTurno)
      {  
        $fechaFormateada = date('Y-m-d', strtotime($fecha)); 
        $horaInicio= Carbon::parse($horaInicio);
        $horaFin= Carbon::parse($horaFin);
        
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
              ->where('IdServicio', $idServcio)   
              ->where('IdProgramacion', '<>', $idProgramacion)               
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
              ->first();
              //->toSql();
         return $programacionExistente;
      }

      private function medicoProgramado($fecha, $horaInicio, $horaFin, $idMedico,$idProgramacion, $idTurno)
      {  
        $fechaFormateada = date('Y-m-d', strtotime($fecha)); 
        $horaInicio= Carbon::parse($horaInicio);
        $horaFin= Carbon::parse($horaFin);
        
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
                ->where('IdMedico', $idMedico) 
                ->where('IdProgramacion', '<>', $idProgramacion)            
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
         return $programacionExistente;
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
