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
            'GeneraFua' => $this->GeneraFua,
            'Activo' => $this->Activo,
            'IdProducto' => $this->IdProducto,
            'EsPuntoCarga' => $this->PuntoCarga->IdPuntoCarga? true: false,

            'IdTipoSexo' => $this->IdTipoSexo,
            'IdTipoEdad' => $this->IdTipoEdad,
            'EdadMinima' => $this->EdadMinima,
            'EdadMaxima' => $this->EdadMaxima,

            'GeneraFuaEnCita' => $this->GeneraFuaEnCita,
            'CostoCeroCe' => $this->CostoCeroCE==='S',
            'RequiereTriaje' => $this->RequiereTriaje,

            'UsaModuloNinoSano' => $this->UsaModuloNinoSano,
            'UsaModuloMaterno' => $this->UsaModuloMaterno,

            'EsTriajeEmer' => $this->EsTriajeEmer,
            'EsTopicoEmer' => $this->EsTopicoEmer,
            'EsObservacionEmer' => $this->EsObservacionEmer,
            'RupturaAdscripcion'=> $this->RupturaAdscripcion,

            'CodigoRenaes' => $this->CodigoRenaes,
            'TiempoPromedioAtencion' => $this->TiempoPromedioAtencion,
            'Color' => $this->Color,
            'RegistraCondicionMaterna' => $this->RegistraCondicionMaterna,
            'UsaModuloOdontologico' => $this->UsaModuloOdontologico,

            'tipoServicio' => $this->TipoServicios->Descripcion,
            'Servicio' => $this->Servicio->Nombre,
            'SincronizaLab'=>$this->SincronizaLab,
            'GeneraFuaEnBuzon'=>$this->GeneraFuaEnBuzon,
            'GeneraOrden' => $this->GeneraOrden,
            'HisProgramas' => $this->HisProgramas,

            'ServiciosSis' => $this->ServiciosSis->map(function($row){
                return [
                    'Codigo' => $row->IdServicio,
                    'Descripcion' => $row->Descripcion,
                ];
            }),

            'Farmacias' => $this->Farmacias->map(function($farm){
                return [
                    'IdFarmacia' => $farm->idAlmacen,
                    'Descripcion' => $farm->descripcion,
                ];
            }),

            'GeneraRecetaDU' => $this->GeneraRecetaDU,
            'TopicoAmbulatorio' => $this->TopicoAmbulatorio,

            'GeneraOrdenTerapia' => $this->GeneraOrdenTerapia,
            'VigenciaReceta' => $this->VigenciaReceta,
            'EsAnatomiaPatologica' => $this->EsAnatomiaPatologica,
            'GeneraCitaRefcon' => $this->GeneraCitaRefcon, 
            'EsTerapia' => $this->EsTerapia,
            'EsProcedimiento' => $this->EsProcedimiento, 
        ];
    }

    protected function calcularEdadMinima(){
        $EdadMinima =$this->EdadMinima;
        switch($this->IdTipoEdad){
            case 1:$EdadMinima =$this->EdadMinima/365; break;
            case 2:$EdadMinima =$this->EdadMinima/30;break;
            case 3:$EdadMinima =$this->EdadMinima;break;
            case 4:$EdadMinima =$this->EdadMinima;break;
        }
        return $EdadMinima;
    }
    protected function calcularEdadMaxima(){
        $EdadMaxima =$this->EdadMaxima;
        switch($this->IdTipoEdad){
            case 1:$EdadMaxima =$this->EdadMaxima/365; break;
            case 2:$EdadMaxima =$this->EdadMaxima/30;break;
            case 3:$EdadMaxima =$this->EdadMaxima;break;
            case 4:$EdadMaxima =$this->EdadMaxima;break;
        }
        return $EdadMaxima;
    }
}
