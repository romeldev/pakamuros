<?php

namespace Modules\Refcon\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RecibirCitaShowResource extends JsonResource
{

    public function toArray($request)
    {   
        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $profesion = $this->MedicoIngreso->Especialidad->ProfesionRefcon;
        $empleado = $this->MedicoIngreso->Empleado;
        $hora = Carbon::parse($this->Hora)->format('H:m');

        return [
            'IdCuenta' => $this->IdCuenta,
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
                'CodigoColegio' => $profesion->CodigoColegio,
                'CodigoProfesion' => $profesion->Codigo,
            ]
        ];
    }
}
