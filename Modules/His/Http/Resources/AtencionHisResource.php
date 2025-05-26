<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHisResource extends JsonResource
{

    public function toArray($request)
    {   
        $triaje = $this->AtencionCe;
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'NumeroAfiliacion' => $this->DatosAdicionales->SisFiliacion->NroAfiliacion ?? null,
            'HoraIngreso' => $this->HoraIngreso,
            'FechaIngreso' => $this->FechaIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio,
            'IdTipoCondicionALEstab' => $this->IdTipoCondicionALEstab,
            'IdTipoServicio' => $this->IdTipoServicio,
            'Paciente' => [
                        'IdPaciente' => $this->Paciente->IdPaciente,
                        'ApellidoPaterno' => $this->Paciente->ApellidoPaterno,
                        'ApellidoMaterno' => $this->Paciente->ApellidoMaterno,
                        'PrimerNombre' => $this->Paciente->PrimerNombre,
                        'SegundoNombre' => $this->Paciente->SegundoNombre,
                        'FechaNacimiento' => $this->Paciente->FechaNacimiento,
                        'IdDocIdentidad' => $this->Paciente->DocIdentidad->CodigoHIS,
                        'NroDocumento' => $this->Paciente->NroDocumento,
                        'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
                        'IdDistritoProcedencia' => $this->Paciente->IdDistritoProcedencia,
                        'IdCentroPobladoProcedencia' => $this->Paciente->IdCentroPobladoProcedencia,
                        'IdEtnia' => $this->Paciente->Etnia->IdEtniaSis,
                        'IdTipoSexo' => $this->Paciente->IdTipoSexo,
                        'IdPaisDomicilio' => $this->Paciente->IdPaisDomicilio,
                        'FechaUltimaRegla' => $this->FechaUltimaMenstruacion,
                        'IdCondicionGestante' => $this->idCondicionMaterna == 0 ? null : $this->idCondicionMaterna,  
            ],
            'IdFinanciamiento' => $this->FuenteFinanciamiento->CodigoHIS,
            'Etnia' => $this->paciente->Etnia->IdEtniaSis,
            'DistritoProcedencia' => $this->paciente->DistritoProcedencia->Nombre
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Nombre.')'
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')',
            'CentroPoblado' => '',
            'Edad' => $this->Edad,
            'IdEdad'  => $this->IdTipoEdad,
            'TipoEdad' => $this->TipoEdad->Codigo,
            'TipoSexo' => $this->Paciente->Sexo->IdTipoSexo,
            'CondicionS' => $this->IdTipoCondicionAlServicio,
            'CondicionE' => $this->IdTipoCondicionALEstab,
            'Peso' => $triaje->TriajePeso ?? null,
            'Talla' => $triaje->TriajeTalla ?? null,
            'Hb' => null,
            'Pc' => $triaje->TriajePerimCefalico ?? null,
            'Pab' => $triaje->TriajePab ?? null,
            'Actividades' => $this->Actividades,

        ];
    }

}
