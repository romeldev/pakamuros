<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultorioShowResource extends JsonResource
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
            'soloTipoSexo' => $this->soloTipoSexo,
            'maximaEdad' => $this->maximaEdad,
            'codigoServicioSEM' => $this->codigoServicioSEM,
            'ubicacionSEM' => $this->ubicacionSEM,
            'codigoServicioHIS' => $this->codigoServicioHIS,
            'CostoCeroCE' => $this->CostoCeroCE,
            'MinimaEdad' => $this->MinimaEdad,
            'idEstado' => $this->idEstado,
            'Triaje' => $this->Triaje,
            'EsObservacionEmergencia' => $this->EsObservacionEmergencia,
            'UsaModuloNinoSano' => $this->UsaModuloNinoSano,
            'UsaModuloMaterno' => $this->UsaModuloMaterno,
            'UsaGalenHos' => $this->UsaGalenHos,
            'TipoEdad' => $this->TipoEdad,
            'UsaFUA' => $this->UsaFUA,
            'codigoServicioSuSalud' => $this->codigoServicioSuSalud,
            'codigoServicioFUA' => $this->codigoServicioFUA,
            'FuaTipoAnexo2015' => $this->FuaTipoAnexo2015,
            'codigoServicioRenaes' => $this->codigoServicioRenaes,
            'EsTriaje' => $this->EsTriaje,
            'EsTopico' => $this->EsTopico,
            'TipoEmergencia' => $this->TipoEmergencia,
            'TiempoPromedioAtencion' => $this->TiempoPromedioAtencion,
            'CondicionMaterna' => $this->CondicionMaterna,
            'UsaModuloOdontologico' =>$this->UsaModuloOdontologico,

            'Servicio' => $this->Servicio->Nombre,
            'TipoServicio' => $this->TipoServicio->Descripcion,
            // 'CondicionMaterna' => $this->servicios->CondicionMaterna,
            'Codigo' => $this->servicios->Codigo,
            



            'ServicioHis' => $this->upsHis,
            'ServicioFua' => $this->upsFua,
            'ServicioSem' => $this->upsSem,


        ];
    }
}
