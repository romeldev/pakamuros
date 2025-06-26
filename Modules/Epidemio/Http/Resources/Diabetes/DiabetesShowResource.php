<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use App\SIGH\Models\Common\Paciente;

use Illuminate\Http\Resources\Json\JsonResource;

class DiabetesShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'Atencion' => $this->atencion(),
            'Seguimiento' => SeguimientoShowResource::make($this),
            'Captacion' => CaptacionShowResource::make($this->Captacion),
            'Laboratorio' => LaboratorioShowResource::make($this->Laboratorio),
            'Comorbilidad' => ComorbilidadShowResource::make($this->Comorbilidad),
            'Complicacion' => ComplicacionShowResource::make($this->Complicacion),
            'Tratamiento' => TratamientoShowResource::make($this->Tratamiento),
            'DatosAdicionales' => DatosAdicionalesShowResource::make($this->DatosAdicionales),
        ];
    }

    private function atencion(){
        $atencion = $this->Atencion;
        return [
            'IdCuenta' => $atencion->IdCuentaAtencion,
            'IdCuentaAtencion' => $atencion->IdCuentaAtencion,
            //Atencion
            'FechaHoraIngreso' => $atencion->FechaHoraIngreso,
            'EstadoCuenta' => $atencion->Cuenta->Estado->Descripcion,
            'EdadText' => $atencion->EdadText,
            'edadEscalaTexto' => $atencion->paciente->edadEscalaTexto,
            'EstadoCuentaColor' => $atencion->Cuenta->Estado->Color,
            'IdFuenteFinanciamiento' =>  $atencion->idFuenteFinanciamiento,
            'FuenteFinanciamiento' => $atencion->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $atencion->TipoFinanciamiento->Descripcion,
            'ServicioIngreso' => $atencion->ServicioIngreso->Nombre,
            'CodigoAsegurado' => $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'MedicoIngreso' => needle($atencion->medicoIngreso->empleado)->ApellidosNombres,
            'IdTipoCondicionAlEstab' => $atencion->IdTipoCondicionALEstab? : Paciente::calCondEstab($atencion->IdPaciente, $atencion->FechaHoraIngreso, $atencion->IdAtencion),
            'IdTipoCondicionAlServicio' => $atencion->IdTipoCondicionAlServicio ? : Paciente::calCondServ($atencion->IdPaciente, $atencion->FechaHoraIngreso, $atencion->IdAtencion, $this->IdServicioIngreso),
        ];
    }
}
