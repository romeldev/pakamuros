<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramacionBuscarSolicitudSopResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $diagnosticos = $this->Diagnosticos->map(function ($item) {
            return [
                'IdDiagnostico' => $item->IdDiagnostico,
                'Codigo' => trim($item->CodigoCIE10),
                'Descripcion' => $item->Descripcion,
            ];
        });

        return [
            'IdSolicitudSop' => $this->id,
            'FechaEstimadaQx' => $this->fecha_estimada_qx,
            'IdPaciente' => $this->paciente_id,
            'TiempoHoras' => $this->tiempo_operatorio,
            'IdCirujano' => $this->Especialista->IdEmpleado,
            'Cirujano' => $this->Especialista->ApellidosNombres,
            'IdServicioOrigen' => $this->Servicio->IdServicio,
            'ServicioOrigen' => $this->Servicio->Nombre,

            'Diagnosticos' => $diagnosticos,

            'Procedimientos' => $this->IntervencionesPivot->map(function ($item) use($diagnosticos) {
                $dx = $diagnosticos->firstWhere('Codigo', trim($item->CodigoCIE10));
                return [
                    'IdProducto' => $item->Producto->IdProducto,
                    'Codigo' => $item->Producto->Codigo,
                    'Nombre' => $item->Producto->Nombre,
                    'Tipo' => $item->tipo,
                    'IdDiagnostico' => $dx? $dx['IdDiagnostico'] : null,
                ];
            }),

            'Atencion' =>  [
                'IdAtencion' => $this->AtencionMaster->IdAtencion,
                'IdCuenta' => $this->AtencionMaster->IdCuenta,
                'idFuenteFinanciamiento' => $this->AtencionMaster->idFuenteFinanciamiento,
                'Fecha' => $this->AtencionMaster->FechaHoraIngreso,
                'Servicio' => $this->AtencionMaster->ServicioIngreso->Nombre,
                'IdMedico' => $this->AtencionMaster->IdMedico,
                'Medico' => $this->AtencionMaster->MedicoIngreso->Empleado->ApellidosNombres,
                'IdEmpleadoMedico' => $this->AtencionMaster->MedicoIngreso->IdEmpleado,
            ],

            'Paciente' => [
                'IdPaciente' => $this->AtencionMaster->Paciente->IdPaciente,
                'ApellidosNombres' => $this->AtencionMaster->Paciente->ApellidosNombres,
                'NumeroHistoria' => $this->AtencionMaster->Paciente->NumeroHistoria,
                'NumeroArchivo' => $this->AtencionMaster->Paciente->NumeroArchivo,
                'Sexo' => $this->AtencionMaster->Paciente->Sexo->Descripcion,
                'FechaNacimiento' => $this->AtencionMaster->Paciente->FechaNacimiento,
            ],

            'IdProgramacion' => $this->Programacion->IdProgramacion,
        ];
    }
}
