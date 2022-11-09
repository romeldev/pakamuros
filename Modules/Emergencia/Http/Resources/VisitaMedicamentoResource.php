<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VisitaMedicamentoResource extends JsonResource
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
            'IdReceta' => $this->idReceta,
            'IdMedicoReceta' => $this->receta->idMedicoReceta,
            'IdEstadoDetalle' => $this->idEstadoDetalle,
            'EstadoDetalle' => $this->estadoDetalle->Estado,

            'IdMedico' => $this->receta->medico->IdMedico,
            'IdEmpleado' => $this->receta->medico->IdEmpleado,
            'Empleado' => $this->receta->medico->empleado->ApellidosNombres,

            'IdItem' => $this->idItem,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,

            'CantidadPedida' => $this->CantidadPedida,
            'CantidadDespachada' => $this->CantidadDespachada,
            'idDosisRecetada' => $this->idDosisRecetada,
            'MotivoAnulacionMedico' => $this->MotivoAnulacionMedico,
        ];
    }
}
