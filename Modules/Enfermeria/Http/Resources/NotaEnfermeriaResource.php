<?php

namespace Modules\Enfermeria\Http\Resources;

use App\SIGH\Models\Common\Atencion;
use Modules\Enfermeria\Models\NotaPlan;
use Modules\Enfermeria\Models\NotaEvaluacion;
use Modules\Enfermeria\Models\NotaDiagnostico;
use Modules\Enfermeria\Models\NotaIntervencion;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;


class NotaEnfermeriaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
       //  Relacion con la tabla EnfNotasPlanes
        $notaPlan = NotaPlan::where('IdNota', $this->IdNota)->get();
        $notaPlanArray = [];

        foreach ($notaPlan as $plan) {
        $notaPlanArray[] = [
        'IdNotaPlan' => $plan->IdNotaPlan,
        'IdNota' => $plan->IdNota,
        'FechaRegistro' => $plan->FechaRegistro,
        'Descripcion' => $plan->Descripcion,
         ];
       }
         //  Relacion con la tabla EnfNotasEvaluaciones
         $notaEvaluacion = NotaEvaluacion::where('IdNota', $this->IdNota)->get();
         $notaEvaluacionArray = [];
 
         foreach ($notaEvaluacion as $evaluacion) {
         $notaEvaluacionArray[] = [
         'IdNotaEvalucion' => $evaluacion->IdNotaEvalucion,
         'IdNota' => $evaluacion->IdNota,
         'FechaRegistro' => $evaluacion->FechaRegistro,
         'Descripcion' => $evaluacion->Descripcion,
          ];
        }
         //  Relacion con la tabla EnfNotasIntervenciones
         $notaIntervencion = NotaIntervencion::where('IdNota', $this->IdNota)->get();
         $notaIntervencionArray = [];
 
         foreach ($notaIntervencion as $ntervencion) {
         $notaIntervencionArray[] = [
         'IdNotaIntervencion' => $ntervencion->IdNotaIntervencion,
         'IdNota' => $ntervencion->IdNota,
         'FechaRegistro' => $ntervencion->FechaRegistro,
         'Descripcion' => $ntervencion->Descripcion,
          ];
        }
              //  Relacion con la tabla evolucion_diagnosticos
              $notaDiagnostico = NotaDiagnostico::where('IdNota', $this->IdNota)->get();
              $notaDiagnosticoArray = [];
      
              foreach ($notaDiagnostico as $diagnostico) {
              $notaDiagnosticoArray[] = [
              'IdNotaDiagnostico' => $diagnostico->IdNotaDiagnostico,
              'IdNota' => $diagnostico->IdNota,
              'FechaRegistro' => $diagnostico->FechaRegistro,
              'Descripcion' => $diagnostico->Descripcion,
               ];
             }
                    //  Relacion con la tabla atenciones
                    $atenciones = Atencion::with('paciente')->where('IdAtencion', $this->IdAtencion)->get();
                    $atencionesArray = [];
            
                    foreach ($atenciones as $atencion) {
                    $atencionesArray[] = [
                    'IdAtencion' => $atencion->IdAtencion,
                    'IdPaciente' => $atencion->IdPaciente,
                    'NombrePaciente' => $atencion->paciente ? $atencion->paciente->ApellidoPaterno . " ".
                     $atencion->paciente->ApellidoMaterno . " " . $atencion->paciente->PrimerNombre : "Nombreno disponible" ,  // Asume que 'nombre' es un campo en la tabla 'pacientes'
                    
                    
                    
                    // SegundoNombre
                    // TercerNombre
                     ];
                   }
          
    
        return [
            'IdNota' => $this->IdNota,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'SecEstancia' => $this->SecEstancia,
            'IdResponsable' => $this->Responsable->ApellidosNombres,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
            'FechaCierre' => $this->FechaCierre,
            'DatosSubjetivos' => $this->DatosSubjetivos,
            'DatosObjetivos' => $this->DatosObjetivos,
            'Observacion' => $this->Observacion,
            'IdSignoVital' => $this->IdSignoVital,

           'Estado' => $this->Estado == 0 ? 'Abierto' : 'Cerrado' ,
           'notaPlan' => $notaPlanArray,
           'notaEvaluacion' => $notaEvaluacionArray,
           'notaIntervencion' => $notaIntervencionArray,
           'notaDiagnostico' => $notaDiagnosticoArray,
           'atenciones' => $atencionesArray,
        //    'Paciente' => new PacienteShowResource($this->Paciente),
       

        ];
    }
}
