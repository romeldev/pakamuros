<?php

namespace Modules\Obstetricia\Http\Resources;

use App\SIGH\Models\Common\Atencion;
use Modules\Obstetricia\Models\NotaPlan;
use Modules\Obstetricia\Models\NotaEvaluacion;
use Modules\Obstetricia\Models\NotaDiagnostico;
use Modules\Obstetricia\Models\NotaIntervencion;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\PacienteShowResource;
use App\SIGH\Models\Maestra\TipoServicio;



class NotaObstetriciaResource extends JsonResource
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
             $emerHosp = $this->EmerHosp ? ($this->IdTipoServicio == TipoServicio::EMERGENCIA ? $this->EmerHosp->AtencionH : $this->EmerHosp->AtencionE) : null;

        return [
            'IdNota' => $this->IdNota,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'NombreServicio' => $this->servicio ->Nombre,  // Nombre del servicio
            'SecEstancia' => $this->SecEstancia,
            'IdResponsablee' => $this->Responsable->ApellidosNombres,
            'IdResponsable' => $this->IdResponsable,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
          //  'FechaCierre' => $this->FechaCierre,
            'DatosSubjetivos' => $this->DatosSubjetivos,
            'DatosObjetivos' => $this->DatosObjetivos,
            'Observacion' => $this->Observacion,
            'IdSignoVital' => $this->IdSignoVital,

           'Estado' => $this->Estado == 0 ? 'Abierto' : 'Cerrado' ,

           'notaPlan' => $notaPlanArray,
           'notaEvaluacion' => $notaEvaluacionArray,
           'notaIntervencion' => $notaIntervencionArray,
           'notaDiagnostico' => $notaDiagnosticoArray,
           
           'Usuario' => $this->Responsable->UserAbrev,
           'Servicio' => $this->Estancia->Servicio->Nombre ?? '',
          //  'IdEstancia' => $this->IdEstanciaHospitalaria,

        ];
    }
}
