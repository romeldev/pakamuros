<?php

namespace Modules\BancoSangre\Http\Resources;

use App\Http\Resources\PacienteResource;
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
            "fechaSolicitud"          => Carbon::parse($this->fechaSolicitud)->format('Y-m-d'),
            "horaSolicitud"           => Carbon::parse($this->horaSolicitud)->format('H:i:s'),
            "codigoPostulante"        => $this->codigoPostulante,
            "estadoexamenfisico"      => $this->estadoExamenFisico,
            "precalificacion"         => $this->precalificacion,
            "tipodonante_text"        => $this->tipodonante->nombre,
            "diferido"                => $this->diferido,
            "motivo_diferido"         => $this->motivo_diferido,
            "paciente"                => optional($this->paciente)->FullName,
            'show_btns'               => $this->show_btns
        ];
    }
}
