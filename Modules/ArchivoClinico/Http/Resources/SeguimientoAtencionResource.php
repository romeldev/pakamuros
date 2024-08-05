<?php

namespace Modules\ArchivoClinico\Http\Resources;

use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoAtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $diagnosticoIngreso = null;
        
        if (in_array($this->IdTipoServicio, [TipoServicio::CONSULTA_EXTERNA/*, TipoServicio::EMERGENCIA*/])){
            $diagnosticoIngreso = $this->AtencionDiagnosticos->first();
        }
        if(in_array($this->IdTipoServicio, [TipoServicio::HOSPITALIZACION, TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS])){
            $diagnosticoIngreso = $this->atencionDiagnosticosIngreso()->first();
        }
        return [

            'IdAtencion'        => $this->IdAtencion,
            'IdCuentaAtencion'  => $this->IdCuentaAtencion,
            'IdPaciente'        => $this->IdPaciente,
            'IdEstadoAtencion'  => $this->idEstadoAtencion,
            'IdTipoServicio'    => $this->IdTipoServicio,
            'TipoServicio'      => $this->TipoServicio->Descripcion,
            'FechaHoraIngreso'  => $this->FechaHoraIngreso2,
            'FechaEgreso'       => $this->FechaEgreso,
            'Especialidad'      => $this->ServicioIngreso->Especialidad->Nombre,
            'ServicioIngreso'   => $this->ServicioIngreso->Nombre,
            'MedicoIngreso'     => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'CitaMotivo'        => $this->AtencionCe->CitaMotivo,
            'DiagnosticoIngreso'  => !empty($diagnosticoIngreso) ? ($diagnosticoIngreso->Diagnostico->CodigoCIE10.' '.$diagnosticoIngreso->Diagnostico->Descripcion) : '',
            'TieneEvolucion'    => count($this->Evoluciones) > 0 ? true : false,

        ];
    }
}
