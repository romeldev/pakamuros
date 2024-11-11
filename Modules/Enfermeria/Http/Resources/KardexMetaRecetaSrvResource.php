<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexMetaRecetaSrvResource extends JsonResource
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
            'IdEvolucion' => $this->IdEvolucion,
            'Fecha' => $this->Fecha->format('d-m-Y H:i:s'),
            'IdCuenta' => $this->Atencion->IdCuentaAtencion,
            'Servicio' => $this->Servicio->Nombre,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Recetas' => $this->RecetasServ->map(function ($receta) {
                return [
                    'IdReceta'  => $receta->idReceta,
                    'Fecha'     => $receta->FechaReceta->format('d-m-Y H:i:s'),
                    'PuntoCarga'=> $receta->PuntoCarga->Descripcion,
                    'IdCuenta'  => $receta->idCuentaAtencion,
                    'Servicio'  => $receta->Servicio->Nombre,
                    'Detalles'  => $receta->Detalles->map(function ($detalle) use($receta) {
                        return [
                            'IdReceta'              => $receta->idReceta,
                            'IdRecetaItem'          => $detalle->idItem,
                            'Cantidad'              => $detalle->CantidadPedida,
                            'Precio'                => $detalle->Precio,
                            'Total'                 => $detalle->Total,
                            'Observaciones'         => $detalle->observaciones,
                            'DxCIE10'               => $detalle->Diagnostico->CodigoCIE10,
                            //ITEMS
                            'IdProducto'            => $detalle->Item->IdProducto,
                            'Codigo'                => $detalle->Item->Codigo,
                            'Nombre'                => $detalle->Item->CodigoNombre,
                        ];
                    }),
                ];
            }),
        ];
    }
}
