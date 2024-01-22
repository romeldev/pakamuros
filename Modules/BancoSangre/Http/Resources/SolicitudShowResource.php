<?php

namespace Modules\BancoSangre\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudShowResource extends JsonResource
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
            'id'                        => $this->id,
            'PostulanteId'              => $this->postulante_id,
            'FechaSolicitud'            => $this->fechaSolicitud->format('Y-m-d'),
            'HoraSolicitud'             => mb_substr($this->horaSolicitud, 0, 5),
            'CodigoPostulante'          => $this->codigoPostulante,
            'CodigoDonante'             => $this->codigoDonante,
            'EstadoExamenFisicoId'      => $this->estadoexamenfisico_id,
            'ObserExamenFisicoId'       => $this->obser_examenFisico,
            'PrecalificacionId'         => $this->precalificacion_id,
            'TipoDonanteId'             => $this->tipodonante_id,
            'CalificaDonanteId'         => $this->calificadonante_id,
            'IdPacienteGalenhos'        => $this->id_pacienteGalenhos,
            'EspecialistaExtrevId'      => $this->EspecialistaExtrevId,
            'EspecialistaValidadorId'   => $this->EspecialistaValidadorId,
            'Diferido'                  => $this->diferido,
            'MotivoDiferido'            => $this->motivo_diferido,
            //
            'ExamenPreDonacionId'       => $this->examenPreDonacion->id ?? null,
        ];
    }
}
