<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DependenciaResource extends JsonResource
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
            'IdAlmacen' => $this->idAlmacen,
            'Descripcion' => $this->descripcion,
            'IdTipoLocales' => $this->idTipoLocales,
            'TipoLocal' => $this->TipoLocal->Descripcion, // 'TipoLocal' => $this->idTipoLocales,
            'IdTipoSuministro' => $this->idTipoSuministro,
            'TipoSuministro' => $this->TipoSuministro->descripcion, // 'TipoSuministro' => $this->idTipoSuministro,
            'IdEstado' => $this->idEstado,
            'Estado' => $this->idEstado ? 'Activo' : 'Inactivo', // 'Activo' : 'Inactivo
            'EstadoColor' => $this->idEstado ? 'success' : 'error', // 'success' : 'danger
            'CodigoSISMED' => $this->codigoSISMED,
            'RegenerarDias' => $this->regenerarDias,
            'RegenerarDiasText' => $this->Dias->implode('text', ', '),
            'RegenerarHora' => $this->regenerarHora,
            'RegenerarEstado' => $this->regenerarEstado,
            'RegenerarEstadoText' => optional($this->EstadoRegeneracionObj)['text'],
            'EsFarmacia' => $this->esFarmacia,
        ];
    }
}
