<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReferenciaResource extends JsonResource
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
            'IdSolicitud' => $this->IdSolicitud,
            'Registro' => $this->FechaRegistro->format('d/m/Y H:i'),
            'IpressDestino' => $this->IpressDestino->Nombre,
            'UpssDestino' => $this->UpssDestino->Descripcion,
            'Paciente' => $this->SolicitudPaciente->ApellidosNombres,
            'Edad' => $this->EdadDetail,
            'Responsable' => $this->ResponsableSolicitud->ApellidosNombres,
            'IdSolicitud' => $this->IdSolicitud,
            'Condicion' => $this->Condicion->Descripcion,
            'Calificacion' => $this->Calificacion->Descripcion,
            
            'Enviado' => $this->FechaEnvio? $this->FechaEnvio->format('d/m/Y H:i'): null,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->Atencion->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'IsSent' => $this->IsSent,
            'Numero' => $this->Numero,
            'TipoServicio' => $this->TipoServicioInfo,
        ];
    }
}
