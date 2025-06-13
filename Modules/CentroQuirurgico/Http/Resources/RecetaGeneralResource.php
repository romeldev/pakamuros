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

            // 'IdRecetaGeneral' => $this->IdRecetaGeneral,
            // 'IdAtencion' => $this->IdAtencion,
            // 'FechaRegistro' => $this->FechaRegistro,
            //  'Receta' => optional($this->CabecerasReceta->first())->IdReceta,
            // 'Detalles' =>RecetaCabeceraUltimaResource::collection($this->cabecerasReceta),

            'IdRecetaGeneral' => $this->IdRecetaGeneral,
            'IdAtencion' => $this->IdAtencion,
            'FechaRegistro' => $this->FechaRegistro,
            'IdReceta' => optional($this->CabecerasReceta->first())->IdReceta,
            'Receta' => optional($this->CabecerasReceta->first())->IdReceta,

            'Detalles' => $this->CabecerasReceta->map(function ($detalle) {
                return [
                    'IdReceta' => $detalle->IdReceta,
                    'IdRecetaGeneral' => $detalle->IdRecetaGeneral,
                    'Nombre' => $detalle->Detalles->map(function ($det) {
                        return optional($det->Item)->CodigoNombre;
                    }),
                    'Via' => $detalle->Detalles->map(function ($det) {
                        return optional($det->Via)->Descripcion;
                    }),
                    'IdVia' => $detalle->Detalles->map(function ($det) {
                        return optional($det)->IdVia;
                    }),
                    'DosisUnitaria' => $detalle->Detalles->map(function ($det) {
                        return optional($det)->DosisUnitaria;
                    }),
                    // 'IdItem' => $detalle->Detalles->map(function ($det) {
                    //     return optional($det)->IdItem;
                    // }),
                    'Dosis' => $detalle->Detalles->map(function ($det) {
                        return $det->DetallesDosis->map(function ($dosis) {
                            return $dosis->Dosis;
                        });
                    }),
                    'Horas' => $detalle->Detalles->map(function ($det) {
                        return $det->DetallesDosis->map(function ($dosis) {
                            return $dosis->HoraRegistro;
                        });
                    }),
                    'IdItem' => $detalle->Detalles->flatMap(function ($det) {
                        return $det->DetallesDosis->pluck('IdItem');
                    }),

                ];
            }),
        ];
    }
}
