<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionBuscarCuentasResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'IdCuenta' => $this->IdCuenta,
            'IdPaciente' => $this->IdPaciente,
            'Edad' => $this->EdadText,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'Sexo' => $this->Paciente->Sexo->Descripcion,
            'NumeroArchivo' => $this->Paciente->NumeroArchivo,
            'NumeroHistoria' => $this->Paciente->NumeroHistoria,
            'idFuenteFinanciamiento' => $this->ProgramacionCqx->Atencion->idFuenteFinanciamiento,


            'IdMedico' => $this->IdMedicoIngreso,
            'IdServicio' => $this->IdServicioIngreso,
            'Medico' => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'Servicio' => $this->ServicioIngreso->Nombre,
            'IdEmpleadoMedico' => $this->MedicoIngreso->IdEmpleado,

            'IdProgramacion' => $this->ProgramacionCqx->IdProgramacion,
            'idFuenteFinanciamiento' => $this->ProgramacionCqx->Atencion->idFuenteFinanciamiento,
        ];
    }
}
