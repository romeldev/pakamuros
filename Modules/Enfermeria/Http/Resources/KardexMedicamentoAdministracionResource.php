<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexMedicamentoAdministracionResource extends JsonResource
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
            'IdMedicamentoAdministracion'       => $this->IdMedicamentoAdministracion,
            'IdMedicamento'                     => $this->IdMedicamento,
            'IdSeguimiento'                     => $this->IdSeguimiento,
            'IdTurno'                           => $this->IdTurno,
            'Turno'                             => $this->Turno->Descripcion,
            'IdEstado'                          => $this->IdEstado,
            'Estado'                            => $this->Estado->EstadoFmt,
            'EstadoColor'                       => $this->Estado->Color,
            'Insumo'                            => $this->Insumo->CodigoNombre,
            'FechaHoraRegistro'                 => $this->FechaHoraRegistro->format('Y-m-d H:i:s'),
            'FechaHoraAdministracion'           => $this->FechaHoraAdministracion->format('Y-m-d H:i:s'),
        ];
    }
}
