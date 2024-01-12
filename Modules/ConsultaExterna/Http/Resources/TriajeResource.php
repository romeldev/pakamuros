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
        $datosAdicionales = $this->Atencion->DatosAdicionales;
        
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
            'TriajeOrigen' => $this->TriajeOrigen,

            // RELACIONES
            'NombrePaciente' => $this->Paciente->ApellidosNombres,
            'ServicioIngreso' => $this->Atencion->ServicioIngreso->Nombre,
            'IdCuenta' => $this->Atencion->IdCuenta,

            'NumeroHistoria' => $this->Paciente->NumeroHistoria,
            'NumeroArchivo' => $this->Paciente->NumeroArchivo,

            'IdFuenteFinanciamiento' => $this->Atencion->IdFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->Atencion->FuenteFinanciamiento->Descripcion,

            'Filiacion' => [
                'IdSiaSis' => $datosAdicionales->IdSiaSis,
                'CodigoAsegurado' => $datosAdicionales->SisFiliacion->CodigoAsegurado,
                'CodigoEstab' => $datosAdicionales->SisFiliacion->CodigoEstab,
                'UbicacionEstab' => $datosAdicionales->SisFiliacion->EstablecimientoAdscrito->DescripcionUbigeo,
                'DescripcionEstab' => $datosAdicionales->SisFiliacion->EstablecimientoAdscrito->Nombre
            ],
        ];
    }
}
