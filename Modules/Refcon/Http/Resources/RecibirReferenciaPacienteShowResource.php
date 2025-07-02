<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecibirReferenciaPacienteShowResource extends JsonResource
{

    public function toArray($request)
    {   
        $hora = $this->HoraIngreso;

        return [
            'IdCuenta' => $this->IdCuenta,
            'IdAtencion' => $this->IdAtencion,
            'NroReferencia' => $this->DatosAdicionales->NroReferenciaOrigen,
            'IdReferencia' => $this->DatosAdicionales->IdReferenciaOrigen,
            'CodigoRenipressDestino' => ltrim(param('DATOS_GENERALES.COD_RENIPRESS'),'0'),
            'FechaCita' => $this->FechaIngreso->format('Y-m-d'),
            'Hora' => $hora,
            'Paciente' => [
                'Nombre' => $this->Paciente->NombreCompleto,
                'IdTipoDocumento' => $this->Paciente->IdDocIdentidad,
                'NroDocumento' => $this->Paciente->NroDocumento,
            ],
        ];
    }
}
