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
            "id" => $this->id,
            "postulante_id"  => $this->postulante_id,
            "edad_postulante_anos"  => $this->edad_postulante_anos,
            "postulante"  => new BSPostulanteResource($this->postulante),
            "fechaSolicitud"  => Carbon::parse($this->fechaSolicitud)->format('Y-m-d'),
            "horaSolicitud"  => Carbon::parse($this->horaSolicitud)->format('H:i:s'),
            "codigoPostulante"  => $this->codigoPostulante,
            "estadoexamenfisico_id"  => $this->estadoexamenfisico_id,
            "estadoexamenfisico"     => $this->estadoExamenFisico,
            "examenFisico"     => isset($this->examenFisico) ? $this->examenFisico->append('estadoexamenfisico_id') : (object)['solicitud_id' =>  $this->id],
            "respuestasExaminador"     => BSRespuestaEncResource::collection($this->respuestasExaminador),
            "respuestasEntrevistador"     => BSRespuestaEncResource::collection($this->respuestasEntrevistador),
            "obser_examenFisico"  => $this->obser_examenFisico,
            "precalificacion_id"  => $this->precalifica_id,
            "precalificacion"  => $this->precalificacion,
            "motivoRetorno"  => $this->motivoRetorno,
            "tiempoRetorno"  => $this->tiempoRetorno,
            "fechaRetorno"  => $this->fechaRetorno,
            "motivoDefinitivo"  => $this->motivoDefinitivo,
            "fechaPrecalifica"  => $this->fechaPrecalifica,
            "fechaUltimaMenstruación"  => $this->fechaUltimaMenstruación,
            "fechaUltimoParto"  => $this->fechaUltimoParto,
            "numGestaciones"  => $this->numGestaciones,
            "tipodonante_id"  => $this->tipodonante_id,
            "tipodonante_text"  => $this->tipodonante->nombre,
            "calificadonante_id"  => $this->calificadonante_id,
            "id_pacienteGalenhos"  => $this->id_pacienteGalenhos,
            'show_btns' => $this->show_btns
        ];
        return parent::toArray($request);
    }
}
