<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BSSolicitudListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"                      => $this->id,
            "edad_postulante_anos"    => $this->edad_postulante_anos,
            "postulante"              => $this->postulante->FullName,
            "nroDocumento"            => $this->postulante->NroDocumento,
            "idTipoSexo"              => $this->postulante->IdTipoSexo,
            "sexo"                    => $this->postulante->TipoSexo->Descripcion,
            "fechaSolicitud"          => Carbon::parse($this->fechaSolicitud)->format('Y-m-d'),
            "horaSolicitud"           => Carbon::parse($this->horaSolicitud)->format('H:i:s'),
            "codigoPostulante"        => $this->codigoPostulante,
            "codigoDonante"           => $this->codigoDonante,
            "estadoexamenfisico"      => $this->estadoExamenFisico,
            "precalificacion"         => $this->preCalificacion,
            "tipodonante_text"        => $this->tipodonante->nombre,
            "diferido"                => $this->diferido,
            "motivo_diferido"         => $this->motivo_diferido,
            "paciente"                => $this->paciente->FullName ?? null,
            'show_btns'               => $this->show_btns
        ];
    }
}
