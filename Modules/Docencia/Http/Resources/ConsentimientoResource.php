<?php

namespace Modules\Docencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsentimientoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdConsentimiento'  => $this->IdConsentimiento,
            'IdAtencion'   => $this->IdAtencion,
            'Servicio'     => $this->Servicio->Nombre,
            'Paciente'     => $this->Paciente->ApellidosNombres,
            'Fecha'        => $this->Fecha->format('dd/mm/Y'),
            'Hora'         => $this->Hora,
            'Representante' => $this->ApellidosNombreRepresentante,
            'Autorizacion' => $this->Autorizacion,
            'UsuarioRegistra' => $this->UsuarioRegistra->ApellidosNombres,
            'UsuarioModifica' => $this->UsuarioModifica->ApellidosNombres ?? null,

        ];
    }
}
