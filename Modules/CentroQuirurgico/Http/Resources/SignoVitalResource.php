<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SignoVitalResource extends JsonResource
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
            'IdSignoVital' => $this->IdSignoVital,
            'IdAtencion' => $this->IdAtencion,
            'Presion' => $this->Presion,
            'Temp' => $this->Temp,
            'Peso' => $this->Peso,
            'Talla' => $this->Talla,
            'Pulso' => $this->Pulso,
            'Sato2' => $this->Sato2,
            'Fc' => $this->Fc,
            'Fr' => $this->Fr,
            'Fecha' => $this->Fecha ? $this->Fecha->format('Y-m-d H:i:s') : '',
            'FechaCreacion' => $this->FechaCreacion ? $this->FechaCreacion->format('Y-m-d H:i:s') : '',
          //  'Fecha' => $this->Fecha,
          // 'Fecha' => $this->Fecha ? $this->Fecha->format('d/m H:i') : '',
         // 'FechaCreacion' => $this->FechaCreacion ? $this->Fecha->format('d/m H:i') : '',
          //  'FechaCreacion' => $this->FechaCreacion ? $this->FechaCreacion->format('H:i') : '',
           // 'Fecha' => $this->Fecha ? $this->Fecha->format('d/m H:i') : '',
          //   'FechaCreacion' => $this->FechaCreacion,



            'IdUsuario' => $this->IdUsuario,
            'PresionSistolica' => $this->PresionSistolica,
            'PresionDiastolica' => $this->PresionDiastolica,
            'Pab' => $this->Pab,
            'Ekg'=> $this->Ekg, //se agrego
            'tiporespiracion'=> $this->TipoRespiracion->Nombre ?? null,
            'IdTipoRespiracion'=> $this->IdTipoRespiracion,
            'Pam'=> $this->Pam, //se agrego
            'Co2'=> $this->Co2, //se agrego
            'Pvc'=> $this->Pvc, //se agrego
            'Biss'=> $this->Biss, //se agrego

            // Relations
            'Usuario' => $this->Responsable->UserAbrev,
            'Servicio' => $this->Estancia->Servicio->Nombre ?? '',
            'IdEstancia' => $this->IdEstanciaHospitalaria,
        ];
    }
}
