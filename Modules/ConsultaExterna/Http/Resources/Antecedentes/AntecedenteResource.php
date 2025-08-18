<?php

namespace Modules\ConsultaExterna\Http\Resources\Antecedentes;

use Illuminate\Http\Resources\Json\JsonResource;

class AntecedenteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdPacienteAntecedente' => $this->IdPacienteAntecedente,
            'IdPaciente'   => $this->IdPaciente,
            'IdAtencion'         => $this->IdAtencion,
            'IdEmpleado'        => $this->IdEmpleado,
            'IdTipoAntecedente'   => $this->IdTipoAntecedente,
            'Descripcion'     => $this->Descripcion,
            'FechaCreacion'        => $this->FechaCreacion,
            'idFuenteFinanciamiento' => $this->Atencion->idFuenteFinanciamiento ?? null,
            //'NombreEmpleado' =>  $this->Empleados->Descripcion,
            'NombreEmpleado' => $this->empleados ? $this->empleados->apellidosNombres : null,

            'DettalePatologico' => new DetalleAPatologicoReosurce($this->DetallePatologico),
            'DetalleFamiliar' => new DetalleAFamiliarResource($this->DetalleFamiliar),
            'DetalleQuirurgico' => new DetalleQuirurgicoResource($this->DetalleQuirurgico),
            'DetalleAlergia' => new DetalleAlergiaResource($this->DetalleAlergia),
            // 'DetalleGinecologico' => new DetalleAGinecologico($this->DetalleGinecologico),
            'DetalleGinecologico' => $this->DetalleGinecologico
                ? new DetalleAGinecologico($this->DetalleGinecologico)
                : null,
            'DetalleObstetrico' => $this->DetalleObstetrico
                ? new DetalleObstetricoResource($this->DetalleObstetrico)
                : null,
            'DetalleNeuro' => $this->DetalleNeuro
                ? new DetalleANeuroResource($this->DetalleObstetrico)
                : null,


            // 'tipo_oclusal'     => new TipoOclusalResource($this->tipoOclusal),
            // 'condiciones'      => []
        ];
    }
}
