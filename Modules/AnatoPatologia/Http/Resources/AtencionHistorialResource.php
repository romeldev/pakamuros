<?php

namespace Modules\AnatoPatologia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHistorialResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'IdAtencion' => $this->IdAtencion,
            'FechaIngreso' => $this->FechaIngreso ? $this->FechaIngreso->format('Y-m-d') : null,
            'Servicio' => $this->servicioIngreso->Nombre,
            'solicitudes' => $this->transformSolicitudes($this->solicitudesAnato),
        ];
    }

    protected function transformSolicitudes($solicitudes)
    {
        return $solicitudes->map(function ($solicitud) {
            return [
                'IdSolicitud' => $solicitud->IdSolicitud,
                'IdInforme' => optional($solicitud->informe)->IdInforme,
                'TipoSolicitud' => $solicitud->TipoSolicitud,
                'nombreSolicitud' => $solicitud->solicitudAnato->Descripcion ?? null, // Mantener compatibilidad
                'CodigoMuestra' => $solicitud->CodigoMuestra,
                'Estado' => $solicitud->Estado,
                'procesos' => $this->getProcesos($solicitud),
            ];
        });
    }

    protected function getProcesos($solicitud)
    {
        $procesos = [];
        
        // Proceso de Solicitud
        if ($solicitud->FechaSolicitud) {
            $procesos[] = [
                'nombre' => 'Solicitud',
                'fecha' => $solicitud->FechaSolicitud,
                'usuario' => optional($solicitud->usuario)->ApellidosNombres ?? null,
            ];
        }

        // Procesos del Informe si existe
        if ($solicitud->informe) {
            $informe = $solicitud->informe;
            
            if ($informe->FechaRecepcion) {
                $procesos[] = [
                    'nombre' => 'Solicitud',
                    'fecha' => $informe->FechaRecepcion ? $informe->FechaRecepcion->format('Y-m-d H:i') : null,
                    'usuario' => optional($informe->solicitudes->usuario)->ApellidosNombres ?? null,
                ];
            }

            if ($informe->updated_at && $informe->EstadoPro == 2) {
                $procesos[] = [
                    'nombre' => 'Resultados',
                    'fecha' => $informe->updated_at ? $informe->updated_at->format('Y-m-d H:i') : null,
                    'usuario' => optional($informe->usuarioFin)->ApellidosNombres ?? null,
                ];
            }
        }

        return $procesos;
    }
}