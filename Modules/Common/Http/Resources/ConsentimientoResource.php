<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;


class ConsentimientoResource extends JsonResource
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
            'id' => $this->id,
            //'IdTipoServicio' => $this->IdTipoServicio,
            'observaciones' => $this->observaciones,
            'estado' => $this->estado,
            'img_huellaPaciente' => $this->img_huellaPaciente,
            'img_huellaEmpleado' => $this->img_huellaEmpleado,
            'img_huellaTestigo' => $this->img_huellaTestigo,
            'fecha_registro' => $this->fecha_registro,
            'paciente_id' => $this->paciente_id,
            'empleado_id' => $this->empleado_id,
            'testigo_id' => $this->testigo_id,

            'NroHistoria' => $this->paciente->NroHistoriaClinica ?? null,
            'ApellidosNombres' => $this->paciente->ApellidosNombres ?? null,
            'DniNroDocumento' => $this->paciente->NroDocumento ?? null,
            'ApellidoPaterno' => $this->testigo->ApellidoPaterno ?? null,
            'ApellidoMaterno' => $this->testigo->ApellidoMaterno ?? null,
            'Nombres' => $this->testigo->Nombres ?? null,
            'DNI' => $this->testigo->DNI ?? null,
            



        ];
    }
}
