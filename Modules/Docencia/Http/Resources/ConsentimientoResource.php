<?php

namespace Modules\Docencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsentimientoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdTipoConsentimiento' => $this->IdTipoConsentimiento,
            'IdConsentimiento'  => $this->IdConsentimiento,
            'IdAtencion'   => $this->IdAtencion,
            'Cuenta'       => $this->Atencion->IdCuentaAtencion,
            'IdServicio'   => $this->IdServicio,
            'Servicio'     => $this->Servicio->Nombre,
            'IdPaciente'   => $this->IdPaciente,
            'Paciente'     => $this->Paciente->ApellidosNombres,
            'Fecha'        => $this->Fecha,
            'Hora'         => $this->Hora,
            'TipoRepresentante' => $this->TipoRepresentante,
            'ApellidosNombreRepresentante' => $this->ApellidosNombreRepresentante,
            'NroDocRepresentante' => $this->NroDocRepresentante,
            'IdTipoDocRepresentante' => $this->IdTipoDocRepresentante,
            'Autorizado' => $this->Autorizado,
            'Video' => $this->Video,
            'Audio' => $this->Audio,
            'Foto' => $this->Foto,
            'Edad' => $this->Edad,
            'IdTipoEdad' => $this->IdTipoEdad,
            'EdadText' => $this->Edad.' '.$this->TipoEdad->Descripcion,
            'IdUsuario' => $this->IdUsuario,
            'UsuarioRegistra' => $this->UsuarioRegistra->ApellidosNombres ?? null,
            'UserAbrev' => $this->UsuarioRegistra->UserAbrev,
            'UsuarioModifica' => $this->UsuarioModifica->ApellidosNombres ?? null,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'TipoConsentimiento' => $this->TipoConsentimiento->Abreviatura,

            //revoca
            'TipoRepresentanteRev' => $this->TipoRepresentanteRev,
            'IdTipoDocRepresentanteRev' => $this->IdTipoDocRepresentanteRev,
            'NroDocRepresentanteRev' => $this->NroDocRepresentanteRev,
            'ApellidosNombreRepresentanteRev' => $this->ApellidosNombreRepresentanteRev,
            'IdUsuarioRev' => $this->IdUsuarioRev,
            'FechaRev' => $this->FechaRev,
            'HoraRev' => $this->HoraRev,
            'UsuarioRevoca' => $this->UsuarioRevoca->ApellidosNombres ?? null,

        ];
    }
}
