<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RQSeguimientoListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this->procedimiento);
        return [
            'IdSeguimiento' => $this->IdSeguimiento,
            'IdTipo' => $this->IdTipo,
            'IdCuenta' => $this->IdCuenta,
            'IdPaciente' => $this->IdPaciente,
            'IdEspecialidadMed' => $this->IdEspecialidadMed,
            'IdEspecialidadQX' => $this->IdEspecialidadQX,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdProcedimiento' => $this->IdProcedimiento,
            'IdTipoRiesgo' => $this->IdTipoRiesgo,
            'Apto' => $this->Apto,
            'EstadoColor' => $this->Apto ? 'success' : 'error',
            'Estado' => $this->Apto ? 'Apto' : 'No Apto',
            'DescripcionEKG' => $this->DescripcionEKG,
            //relaciones
            'Tipo' => $this->Tipo->Descripcion,
            'Paciente' => capitalize($this->Paciente->NombreCompleto),
            'NroHistoriaClinica' => $this->Paciente->NroDocumento,
            'EspecialidadMedica' => $this->EspecialidadMedica->Nombre,
            'EspecialidadQX' => $this->EspecialidadQX->Nombre,
            'Diagnostico' => $this->Diagnostico->Descripcion,
            'Procedimiento' => $this->Procedimiento->Nombre,
            'TipoRiesgo' => $this->TipoRiesgo->Descripcion,
            'FechaCreacion' => $this->created_at->format('d-m-Y H:i:s'),
        ];
    }
}
