<?php

namespace Modules\Docencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsentimientoAtencionResource  extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdConsentimiento'  => $this->IdConsentimiento,
            'IdAtencion'   => $this->IdAtencion,
            'Cuenta'       => $this->Atencion->IdCuentaAtencion,
            'IdServicio'   => $this->IdServicio,
            'Servicio'     => $this->Servicio->Nombre,
            'IdUsuario' => $this->IdUsuario,
            'UsuarioRegistra' => $this->UsuarioRegistra->ApellidosNombres ?? null,
            'UserAbrev' => $this->UsuarioRegistra->UserAbrev,
            'TipoConsentimiento' => $this->TipoConsentimiento,
            //'UsuarioModifica' => $this->UsuarioModifica->ApellidosNombres ?? null,

        ];
    }
}
