<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexMetaRecetaFarmResource extends JsonResource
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
            'Recetas' => $this->RecetasFarm->map(function ($receta) {
                return [
                    'IdReceta'  => $receta->idReceta,
                    'Fecha'     => $receta->FechaReceta->format('d-m-Y H:i:s'),
                    'IdCuenta'  => $receta->idCuentaAtencion,
                    'Servicio'  => $receta->Servicio->Nombre,
                    'Detalles'  => $receta->Detalles->map(function ($detalle) {
                        // dd($detalle->Frecuencia);
                        return [
                            'IdProducto'            => $detalle->Item->IdProducto,
                            'Codigo'                => $detalle->Item->Codigo,
                            'Nombre'                => $detalle->Item->CodigoNombre,
                            'IdViaAdministracion'   => $detalle->IdViaAdministracion,
                            'Via'                   => $detalle->Via->Descripcion,
                            'UnidadMedida'          => $detalle->UnidadMedida,
                            'DosisUnitaria'         => $detalle->DosisUnitaria,
                            'DuracionTratamiento'   => $detalle->DuracionTratamiento,
                            'IdFrecuencia'          => $detalle->IdFrecuencia,
                            'Frecuencia'            => $detalle->FrecuenciaModel->Descripcion,
                            'Observaciones'         => $detalle->Frecuencia,
                            'Cantidad'              => $detalle->CantidadPedida,
                            'Precio'                => $detalle->Precio,
                            'Indicacion'            => $detalle->Indicacion2,
                        ];
                    }),
                ];
            }),
        ];
    }
}
