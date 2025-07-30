<?php

namespace Modules\His\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AtencionProgramacionResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Id'             => optional($this->HisAtencion)->Id,
            'IdAtencion'        => $this->IdAtencion,
            'Paciente'          => $this->Paciente->ApellidosNombres,
            'NroDocumento'      => $this->Paciente->NroDocumento,
            'Edad'              => $this->Edad,
            'FechaIngreso'      => Carbon::parse($this->FechaIngreso->format('Y-m-d') . ' ' . $this->HoraIngreso),
            'FechaCrea'         => optional($this->HisAtencion->FechaCrea)->format('d/m/Y H:i'),
            'UsuarioCrea'       => $this->HisAtencion->UsuarioCrea->ApellidosNombres ?? null,
            'Atiende'           => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'Cuenta'            => $this->IdCuentaAtencion,
            'Servicio'          => $this->ServicioIngreso->Nombre,
            'Estado'            => optional($this->HisAtencion)->Estado,
            'IdCitaMinsa'       => optional($this->HisAtencion)->IdCitaMinsa,
            'IdMedico'          => $this->HisAtencion->IdMedico,
            'Doc'               => DocResource::make($this->Cita->Programacion->DocHojaHis),
        ];
    }
}
