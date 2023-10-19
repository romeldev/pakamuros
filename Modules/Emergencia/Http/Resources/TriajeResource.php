<?php

namespace Modules\Emergencia\Http\Resources;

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

        // $this->load([
        //     'triajeDiagnosticos.diagnostico',
        //     'triajeDiagnosticos.subclasificacionDx',
        //     'triajeDiagnosticos.ordenDx',
        // ]);

        return [
            'IdTriaje' => $this->IdTriaje,
            'IdIngreso' => $this->IdIngreso,
            'IdEmpleado' => $this->IdUsuario,
            'TipoAtencion' => $this->TipoAtencion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'IdTipoGravedad' => $this->IdTipoGravedad,
            'IdCausaExternaMorbilidad' => $this->IdCausaExternaMorbilidad,
            'MotivoConsulta' => $this->MotivoConsulta,
            'FechaIngreso' => $this->Ingreso->FechaIngreso,
            'diagnosticos' => $this->triajeDiagnosticos->map(function($item){
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'Diagnostico' => $item->diagnostico->Descripcion,
                    'IdSubclasificacionDx' => $item->IdSubclasificacionDx,
                    'IdOrdenDx' => $item->IdOrdenDx,
                    //RELACIONES
                    'CodigoDiagnostico' => $item->diagnostico->Codigo,
                    'SubclasificacionDx' => $item->subclasificacionDx->Descripcion,
                    'OrdenDx' => $item->ordenDx->Descripcion,
                ];
            }),
        ];
    }
}
