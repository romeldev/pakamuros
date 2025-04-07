<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotaQuirurgicoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdNota' => $this->IdNota,
            'IdAtencion' => $this->IdAtencion,
           // 'IdServicio' => $this->IdServicio,
            'IdResponsable' => $this->IdResponsable,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
            'DatosObjetivos' => $this->DatosObjetivos,
            'DatosSubjetivos' => $this->DatosSubjetivos,
            'CierreFinal' => $this->CierreFinal,
            'Apreciacion' => $this->Apreciacion,
            'PlanPreanestesica' => $this->PlanPreanestesica ?? null,
           // 'IdReporteAnestesiologo' => $this->IdReporteAnestesiologo,
           // 'IdEstanciaHospitalaria'=> $this->IdEstanciaHospitalaria,
           

            // Relations
            'IdReporteAnestesiologo' => $this->reporteAnestesiologo->IdReporteAnestesiologo ?? null,
            'Usuario' => $this->Responsable->UserAbrev,
            'Servicio' => $this->Estancia->Servicio->Nombre ?? '',
          
        ];
    }
}
