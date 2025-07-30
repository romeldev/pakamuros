<?php

namespace Modules\Refcon\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Resources\Json\JsonResource;

class RecibirCitaShowResource extends JsonResource
{

    public function toArray($request)
    {   
        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $empleado = $this->MedicoIngreso->Empleado;
        $hora = $this->HoraIngreso;

        return [
            'IdCuenta' => $this->IdCuenta,
            'IdAtencion' => $this->IdAtencion,
            'NroReferenciaOrigen' => $this->DatosAdicionales->NroReferenciaOrigen,
            'IdReferenciaOrigen' => $this->DatosAdicionales->IdReferenciaOrigen,
            'CodigoIpressOrigen' => $ipressOrigen? $ipressOrigen->CodigoSusalud : null,
            'IdServicio' => $this->IdServicioIngreso,
            'Fecha' => $this->FechaIngreso->format('Y-m-d'),
            'Hora' => $hora,
            'Turno' => $hora <= '13:59' ? 'M' : 'T',
            'Paciente' => [
                'Nombre' => $this->Paciente->NombreCompleto,
                'IdTipoDocumento' => $this->Paciente->IdDocIdentidad,
                'NroDocumento' => $this->Paciente->NroDocumento,
            ],
            'Medico' => [
                'IdEmpleado' => $empleado->IdEmpleado,
                'Nombres' => $empleado->Nombres,
                'ApellidoMaterno' => $empleado->ApellidoMaterno,
                'ApellidoPaterno' => $empleado->ApellidoPaterno,
                'FechaNacimiento' => $empleado->FechaNacimiento->format('Y-m-d'),
                'NroDocumento' => $empleado->NroDocumento,
                'CodigoSexo' => $empleado->IdTipoSexo==1? 'M': ($empleado->IdTipoSexo==2? 'F': null),
                'CodigoDocumento' => $empleado->TipoDocumento->CodigoRefcon,
                'CodigoColegio' => $empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio,
                'CodigoProfesion' => $empleado->TipoEmpleado->ProfesionRefcon->Codigo,
            ]
        ];
    }
}
