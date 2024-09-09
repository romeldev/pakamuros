<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteReportadoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Id'            => $this->Id,
            'IdPaciente'    => $this->IdPaciente,
            'Observacion'   => $this->Observacion,
            'Respuesta'     => $this->Respuesta,
            //'Atendido'      => $this->Atendido,
            'Estado'        => $this->Estado,
            'IdUsuarioCrea' => $this->IdUsuarioCrea,
            'UsuarioCrea'   => $this->UsuarioCrea->ApellidosNombres,
            'IdUsuarioAutoriza' => $this->IdUsuarioAutoriza,
            'UsuarioAutoriza'   => $this->UsuarioAutoriza ? $this->UsuarioAutoriza->ApellidosNombres : null,
            'IdUsuarioResuelve' => $this->IdUsuarioResuelve,
            'UsuarioResuelve'   => $this->UsuarioResuelve ? $this->UsuarioResuelve->ApellidosNombres : null,
            'FechaRegistro'     => $this->FechaRegistro ? $this->FechaRegistro->format('d/m/Y') : null,
            'FechaResolucion'   => $this->FechaResolucion ? $this->FechaResolucion->format('d/m/Y') : null,
        ];
    }
}
