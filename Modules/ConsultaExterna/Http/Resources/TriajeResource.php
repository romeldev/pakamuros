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
        // $datosAdicionales = $this->Atencion->DatosAdicionales;
        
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
            'TriajeFrecCardiaca' => $this->TriajeFrecCardiaca,
            'TriajePab' => $this->TriajePab,
            'CondicionMaterna' => $this->CondicionMaterna,
            'TriajeOrigen' => $this->TriajeOrigen,

            // RELACIONES
            'NombrePaciente' => $this->Atencion->Paciente->ApellidosNombres,
            'ServicioIngreso' => $this->Atencion->ServicioIngreso->Nombre,
            'IdCuenta' => $this->Atencion->IdCuenta,

            'NumeroHistoria' => $this->Atencion->Paciente->NumeroHistoria,
            'NumeroArchivo' => $this->Atencion->Paciente->NumeroArchivo,

            'IdFuenteFinanciamiento' => $this->Atencion->IdFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->Atencion->FuenteFinanciamiento->Descripcion,
            /*'IdEmpleadoAutoriza' => $this->IdEmpleadoAutoriza,
            'EmpleadoAutoriza' => ['value' => $this->EmpleadoAutoriza->IdEmpleado, 'text' => $this->EmpleadoAutoriza->ApellidosNombres]*/

        ];
    }
}
