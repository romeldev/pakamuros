<?php

namespace Modules\BancoSangre\Http\Resources\Seleccion;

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
        $examenPreDonacion = $this->examenPreDonacion ? $this->examenPreDonacion->append('diferido', 'motivo_diferido','acces_venoso_id') : $this->examenPreDonacion;
        return [
            "id"                      => $this->id,
            "postulante_id"           => $this->postulante_id,
            "edad_postulante_anos"    => $this->edad_postulante_anos,
            "postulante"              => new BSPostulanteResource($this->postulante),
            "fechaSolicitud"          => Carbon::parse($this->fechaSolicitud)->format('Y-m-d'),
            "horaSolicitud"           => Carbon::parse($this->horaSolicitud)->format('H:i:s'),
            "codigoPostulante"        => $this->codigoPostulante,
            "estadoexamenfisico_id"   => $this->estadoexamenfisico_id,
            "estadoexamenfisico"      => $this->estadoExamenFisico,
            "examenPreDonacion"       => $examenPreDonacion,
            "examenFisico"            => isset($this->examenFisico) ? $this->examenFisico->append('estadoexamenfisico_id') : (object)['solicitud_id' =>  $this->id],
            "respuestasExaminador"    => BSRespuestaEncResource::collection($this->respuestasExaminador),
            "respuestasEntrevistador" => BSRespuestaEncResource::collection($this->respuestasEntrevistador),
            "obser_examenFisico"      => $this->obser_examenFisico,
            "precalificacion_id"      => $this->precalifica_id,
            "precalificacion"         => $this->precalificacion,
            "precalificacionDetalle"  => $this->precalificacionDetalle,
            "tipodonante_id"          => $this->tipodonante_id,
            "tipodonante_text"        => $this->tipodonante->nombre,
            "calificadonante_id"      => $this->calificadonante_id,
            "id_pacienteGalenhos"     => $this->id_pacienteGalenhos,
            "paciente"                => new PacienteResource($this->paciente),
            "diferido"                => $this->diferido,
            "motivo_diferido"         => $this->motivo_diferido,
            'show_btns'               => $this->show_btns
        ];
        return parent::toArray($request);
    }
}
