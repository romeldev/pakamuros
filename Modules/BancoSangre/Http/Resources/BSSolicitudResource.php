<?php

namespace Modules\BancoSangre\Http\Resources;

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
            "id_postulante"  => $this->id_postulante,
            "fechaSolicitud"  => Carbon::parse($this->fechaSolicitud)->format('d-m-Y H:i'),
            "codigoPostulante"  => $this->codigoPostulante,
            "id_estadoExamenFisico"  => $this->id_estadoExamenFisico,
            "obser_examenFisico"  => $this->obser_examenFisico,
            "id_precalifica"  => $this->id_precalifica,
            "motivoRetorno"  => $this->motivoRetorno,
            "tiempoRetorno"  => $this->tiempoRetorno,
            "fechaRetorno"  => $this->fechaRetorno,
            "motivoDefinitivo"  => $this->motivoDefinitivo,
            "fechaPrecalifica"  => $this->fechaPrecalifica,
            "fechaUltimaMenstruación"  => $this->fechaUltimaMenstruación,
            "fechaUltimoParto"  => $this->fechaUltimoParto,
            "numGestaciones"  => $this->numGestaciones,
            "id_tipoDonante"  => $this->id_tipoDonante,
            "id_calificaDonante"  => $this->id_calificaDonante,
            "id_pacienteGalenhos"  => $this->id_pacienteGalenhos
        ];
        return parent::toArray($request);
    }
}
