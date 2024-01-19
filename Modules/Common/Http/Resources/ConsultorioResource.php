<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\CamaResource;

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
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicio' => $this->IdServicio,
            'Nombre' => $this->Nombre,
            'Codigo' => $this->Codigo,
            'UsaFua' => $this->UsaFua,
            'Activo' => $this->Activo,
            'IdProducto' => $this->IdProducto,
            'EsPuntoCarga' => $this->PuntoCarga->IdPuntoCarga? true: false,
            
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdTipoEdad' => $this->IdTipoEdad,
            'EdadMinima' => $this->EdadMinima,
            'EdadMaxima' => $this->EdadMaxima,
            
            'GeneraFuaEnCita' => $this->GeneraFuaEnCita,
            'CostoCeroCe' => $this->CostoCeroCe,
            'RequiereTriaje' => $this->RequiereTriaje,
            
            'UsaModuloNinoSano' => $this->UsaModuloNinoSano,
            'UsaModuloMaterno' => $this->UsaModuloMaterno,
            
            'EsTriajeEmer' => $this->EsTriajeEmer,
            'EsTopicoEmer' => $this->EsTopicoEmer,
            'EsObservacionEmer' => $this->EsObservacionEmer,
            
            'CodigoServicioRenaes' => $this->CodigoServicioRenaes,
            'TiempoPromedioAtencion' => $this->TiempoPromedioAtencion,
            'Color' => $this->Color,

            'Servicio' => $this->Servicio->Nombre,

            'ServiciosSis' => $this->ServiciosSis->map(function($row){
                return [
                    'Codigo' => $row->IdServicio,
                    'Descripcion' => $row->Descripcion,
                ];
            }),
        ];
    }
}
