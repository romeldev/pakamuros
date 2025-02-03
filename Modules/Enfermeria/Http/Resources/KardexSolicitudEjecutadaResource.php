<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexSolicitudEjecutadaResource extends JsonResource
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
            'IdSolicitudEjecutada'        => $this->IdSolicitudEjecutada,
            'IdSeguimiento'               => $this->IdSeguimiento,
            'IdReceta'                    => $this->IdReceta,
            'IdRecetaItem'                => $this->IdRecetaItem,
            'IdProducto'                  => $this->IdProducto,
            'Cantidad'                    => $this->Cantidad,
            'IdTurno'                     => $this->IdTurno,
            'IdEstado'                    => $this->IdEstado,
            'FechaHoraEjecucion'          => $this->FechaHoraEjecucion->format('Y-m-d H:i:s'),
            'FechaHoraRegistro'           => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            //
            'Turno'                       => $this->Turno->Descripcion,
            'Estado'                      => $this->Estado->EstadoFmt,
            'EstadoColor'                 => $this->Estado->Color,
            'Producto'                    => $this->Item->CodigoNombre,
            'PuntoCarga'                  => $this->PuntoCarga->Descripcion,
        ];
    }
}
