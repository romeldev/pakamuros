<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\Http\Resources\CBasicSeguroSisResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Models\RQConfigLab;
use Modules\Common\Http\Resources\ResultadoLabResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;
use Modules\Laboratorio\Models\v1\Examen;

class AtencionSSOPShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this->Paciente->DocIdentidad->Descripcion);
        return [
            // ATENCION
            'IdAtencion'                => $this->IdAtencion,
            'IdCuenta'                  => $this->IdCuenta,
            'IdPaciente'                => $this->IdPaciente,
            'IdServicioIngreso'         => $this->IdServicioIngreso,
            'IdEspecialidadIngreso'     => $this->ServicioIngreso->Especialidad->IdEspecialidad,
            'IdEspecialidadActual'      => $this->EstanciaActual->IdServicio,
            'CuentaInfo'                => $this->InfoText,
            'CuentaColor'               => $this->Cuenta->Estado->Color,
            'IdSiaSis'                  => $this->DatosAdicionales->IdSiaSis,
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            'idFuenteFinanciamiento'      => $this->idFuenteFinanciamiento,
            //PACIENTE
            'NroHistoriaClinica'        => $this->Paciente->NroHistoriaClinica,
            'ApellidosNombres'          => $this->Paciente->ApellidosNombres,
            'TipoDocumento'             => $this->Paciente->DocIdentidad->Descripcion,
            'NroDocumento'              => $this->Paciente->NroDocumento,
            'DireccionDomicilio'        => $this->Paciente->DireccionDomicilio,
            'IdTipoEdad'                => $this->Paciente->IdTipoEdad,
            'Edad'                      => $this->Paciente->Edad,
            'EdadText'                  => $this->Paciente->EdadText,
            'Sexo'                      => $this->Paciente->Sexo->Descripcion,
            'FuenteFinanciamiento'      => $this->FuenteFinanciamiento->Descripcion,
            //SIS
            'TipoSIS'                   => optional($this->DatosAdicionales->SeguroSis)->descTipoSeguro,
            'SIS'                       => optional($this->DatosAdicionales->SeguroSis)->SisText,
            'IdSiaSis'                  => optional($this->DatosAdicionales->SeguroSis)->idNumReg,
            //Lab
            'Diagnosticos'              => AtencionDiagnosticoResource::collection($this->AtencionDiagnosticos),
            'Hemoglobina'               => ResultadoLabResource::make($this->Paciente->ultimoResultadoLab('85018')) ?? null,
            'GrupoSanguineo'            => ResultadoLabResource::make($this->Paciente->ultimoResultadoLab('86900')) ?? null,
            'FactorRH'                  => ResultadoLabResource::make($this->Paciente->ultimoResultadoLab('86901')) ?? null,
            // 'SeguroSis'                 => new CBasicSeguroSisResource($this->DatosAdicionales->SeguroSis),

        ];
    }

}
