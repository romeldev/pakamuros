<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexMetaRecetaResource extends JsonResource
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
            'IdReceta'  => $this->idReceta,
            'Fecha'     => $this->FechaReceta->format('d-m-Y H:i:s'),
            'IdCuenta'  => $this->idCuentaAtencion,
            'Servicio'  => $this->Servicio->Nombre,
            'Detalles'  => $this->Detalles->map(function ($detalle) {
                return [
                    'IdProducto'            => $detalle->Item->IdProducto,
                    'Codigo'                => $detalle->Item->Codigo,
                    'Nombre'                => $detalle->Item->CodigoNombre,
                    'Via'                   => $detalle->Via->Descripcion,
                    'UnidadMedida'          => $detalle->UnidadMedida,
                    'DosisUnitaria'         => $detalle->DosisUnitaria,
                    'DuracionTratamiento'   => $detalle->DuracionTratamiento,
                    'IdFrecuencia'          => $detalle->IdFrecuencia,
                    'Observaciones'         => $detalle->observaciones,
                    'Cantidad'              => $detalle->CantidadPedida,
                    'Precio'                => $detalle->Precio,
                    'Indicacion'            => $detalle->Indicacion2,
                ];
            }),
        ];
    }
}
