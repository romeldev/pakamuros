<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecetaGeneralResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'IdRecetaGeneral' => $this->IdRecetaGeneral,
            'IdAtencion' => $this->IdAtencion,
            'FechaRegistro' => $this->FechaRegistro,
          //  'IdReceta' => $this->CabecerasReceta->IdReceta
          //  'atencion' => new AtencionResource($this->whenLoaded('atencion')), // Relación con Atencion
           // 'detalles' => RecetaDetalleUltimaResource::collection($this->whenLoaded('detalles')) // Relación con Detalles
        ];
    }
}