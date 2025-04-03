<?php

namespace Modules\CentroQuirurgico\Http\Resources;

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
            'Detalles' =>RecetaCabeceraUltimaResource::collection($this->cabecerasReceta),
            
        ];
    }
}