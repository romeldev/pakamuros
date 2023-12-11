<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultorioResource extends JsonResource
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
            'IdConsultorio' => $this->IdConsultorio,
            'Nombre' => $this->Nombre,
            'IdServicio' => $this->IdServicio,
            'IdTipoServicio' => $this->IdTipoServicio,
            'Codigo' => $this->Codigo,
            'SVG' => $this->SVG,
            'IdProducto' => $this->IdProducto,
            'SoloTipoSexo' => $this->soloTipoSexo,
            'MaximaEdad' => $this->maximaEdad,
            'CodigoServicioSEM' => $this->codigoServicioSEM,
            'UbicacionSEM' => $this->ubicacionSEM,
            'CodigoServicioHIS' => $this->codigoServicioHIS,
            'CostoCeroCE' => $this->CostoCeroCE,
            'MinimaEdad' => $this->MinimaEdad,
            'IdEstado' => $this->idEstado,
            'Triaje' => $this->Triaje,
            'EsObservacionEmergencia' => $this->EsObservacionEmergencia,
            'UsaModuloNinoSano' => $this->UsaModuloNinoSano,
            'UsaModuloMaterno' => $this->UsaModuloMaterno,
            'UsaGalenHos' => $this->UsaGalenHos,
            'TipoEdad' => $this->TipoEdad,
            'UsaFUA' => $this->UsaFUA,
            'CodigoServicioSuSalud' => $this->codigoServicioSuSalud,
            'CodigoServicioFUA' => $this->codigoServicioFUA,
            'FuaTipoAnexo2015' => $this->FuaTipoAnexo2015,
            'CodigoServicioRenaes' => $this->codigoServicioRenaes,
            'EsTriaje' => $this->EsTriaje,
            'EsTopico' => $this->EsTopico,
            'TipoEmergencia' => $this->TipoEmergencia,
            'TiempoPromedioAtencion' => $this->TiempoPromedioAtencion,

            'Servicio' => $this->Servicio->Nombre,
            'TipoServicio' => $this->TipoServicio->Descripcion,
        ];
    }
}
