<?php

namespace Modules\ArchivoClinico\Http\Resources;

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoAtencionResource extends JsonResource
{

    public function toArray($request)
    {   
        $diagnosticoIngreso = [];
        $diagnosticoEgreso = [];
        $evoluciones = [];
        
        if (in_array($this->IdTipoServicio, [TipoServicio::CONSULTA_EXTERNA])){
            $diagnosticoIngreso = SeguimientoDiagnosticosResource::collection($this->AtencionDiagnosticos);
        }
        if(in_array($this->IdTipoServicio, [TipoServicio::HOSPITALIZACION, TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS])){
            $diagnosticoIngreso = SeguimientoDiagnosticosResource::collection($this->AtencionDiagnosticosIngreso);
            $diagnosticoEgreso = SeguimientoDiagnosticosResource::collection($this->AtencionDiagnosticosEgreso);
            $evoluciones = $this->Evoluciones->sortBy('IdEvolucion')->map(function($evo){
                return [
                    'IdEvolucion' => $evo->IdEvolucion,
                    'Servicio' => $evo->Servicio->Nombre ?? null,
                    'Fecha'    => $evo->Fecha ? $evo->Fecha->format('d/m/Y H:i') : null,
                    'Diagnosticos' => SeguimientoDiagnosticosResource::collection($evo->evolucionDiagnosticos)
                ];
            });
        }
        return [

            'IdAtencion'        => $this->IdAtencion,
            'IdCuentaAtencion'  => $this->IdCuentaAtencion,
            'IdPaciente'        => $this->IdPaciente,
            'IdEstadoAtencion'  => $this->idEstadoAtencion,
            'IdTipoServicio'    => $this->IdTipoServicio,
            'TipoServicio'      => $this->TipoServicio->Descripcion,
            'ColorServicio'     => $this->TipoServicio->Color,
            'PacienteFallec'    => $this->IdCondicionAlta,
            'EstadoPaciente'    => $this->condicionAlta->Descripcion,
            'FechaHoraIngreso'  => $this->FechaHoraIngreso2,
            'FechaEgreso'   => $this->FechaHoraEgreso ? $this->FechaHoraEgreso->format('d/m/Y H:i') : null,
            'Especialidad'      => $this->ServicioIngreso->Especialidad->Nombre,
            'ServicioIngreso'   => $this->ServicioIngreso->Nombre,
            'MedicoIngreso'     => $this->MedicoIngreso->Empleado->ApellidosNombres,
            'CitaMotivo'        => $this->AtencionCe->CitaMotivo,
            'MotivoEmerHospi'        => $this->evoluciones->first()->Motivo ?? null,
            'DiagnosticoIngreso'  =>  $diagnosticoIngreso,
            'DiagnosticoEgreso' => $diagnosticoEgreso,
            'Evoluciones'     => $evoluciones,
        ];
    }
}
