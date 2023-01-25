<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdAtencion' => $this->idAtencion,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,

            'TriajeEdad' => $this->TriajeEdad,
            'TriajePresion' => $this->TriajePresion,
            'TriajeTalla' => $this->TriajeTalla,
            'TriajeTemperatura' => $this->TriajeTemperatura,
            'TriajePeso' => $this->TriajePeso,
            'TriajeFecha' => $this->TriajeFecha,
            'TriajeIdUsuario' => $this->TriajeIdUsuario,
            'TriajePulso' => $this->TriajePulso,
            'TriajeFrecRespiratoria' => $this->TriajeFrecRespiratoria,
            'TriajePerimCefalico' => $this->TriajePerimCefalico,
            'TriajeFrecCardiaca' => $this->TriajeFrecCardiaca,
            'TriajeOrigen' => $this->TriajeOrigen,
            'TriajePerimAbdominal' => $this->TriajePerimAbdominal,
            'TriajeSaturacion' => $this->TriajeSaturacion,

            // RELACIONES
            'NombrePaciente' => $this->Paciente->ApellidosNombres,
            'ServicioIngreso' => $this->Atencion->servicioIngreso->Nombre,
            'IdCuenta' => $this->Atencion->IdCuenta,
<<<<<<< HEAD

            'Atencion' => new TriajeAtencionResource($this->Atencion),
            'Paciente' => new TriajePacienteResource($this->Paciente),
=======
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
        ];
    }
}
