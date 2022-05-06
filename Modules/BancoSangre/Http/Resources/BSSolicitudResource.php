<?php

namespace Modules\BancoSangre\Http\Resources;

use App\Http\Resources\PacienteResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BSSolicitudResource extends JsonResource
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
            "postulante_id"  => $this->postulante_id,
            "postulante"  => new BSPostulanteResource($this->postulante),
            "fechaSolicitud"  => Carbon::parse($this->fechaSolicitud)->format('d-m-Y H:i'),
            "codigoPostulante"  => $this->codigoPostulante,
            "estadoexamenfisico_id"  => $this->estadoexamenfisico_id,
            "obser_examenFisico"  => $this->obser_examenFisico,
            "precalificacion_id"  => $this->precalifica_id,
            "motivoRetorno"  => $this->motivoRetorno,
            "tiempoRetorno"  => $this->tiempoRetorno,
            "fechaRetorno"  => $this->fechaRetorno,
            "motivoDefinitivo"  => $this->motivoDefinitivo,
            "fechaPrecalifica"  => $this->fechaPrecalifica,
            "fechaUltimaMenstruación"  => $this->fechaUltimaMenstruación,
            "fechaUltimoParto"  => $this->fechaUltimoParto,
            "numGestaciones"  => $this->numGestaciones,
            "tipodonante_id"  => $this->tipodonante_id,
            "calificadonante_id"  => $this->calificadonante_id,
            "id_pacienteGalenhos"  => $this->id_pacienteGalenhos
        ];
        return parent::toArray($request);
    }
}
