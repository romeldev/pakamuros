<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetasShowResource extends JsonResource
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
            'IdRecetaGeneral' => $this->IdRecetaGeneral,
            'IdAtencion' => $this->IdAtencion,
            'FechaRegistro' => $this->FechaRegistro,
            'item' => RecetaDetalleUltimaResource::collection($this->whenLoaded('item')),
           
            'CabecerasReceta' => $this->whenLoaded('CabecerasReceta', function () {
                return $this->CabecerasReceta->map(function ($cabecera) {
                    return [
                      //  'IdReceta' => $cabecera->IdReceta,
                        //'IdRecetaGeneral' => $cabecera->IdRecetaGeneral,
                        'Detalles' => $cabecera->relationLoaded('detalles') 
                            ? $cabecera->detalles->map(function ($detalle) {
                                return [
                                    'IdReceta' => $detalle->IdReceta,
                                    'DosisUnitaria' => $detalle->DosisUnitaria,
                                    // Agrega aquí otros campos que necesites
                                ];
                            }) 
                            : [], // Si no está cargado, devuelve un array vacío
                    ];
                });
            }),

        ];
    }
}
