<?php

namespace Modules\AnatoPatologia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InformesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $tipoSolicitud = $this->solicitudes->solicitudAnato->IdTipoSolicitud ?? null;

        return [
            'IdInforme' => $this->IdInforme,
            'Firma' => FirmaResource::make($this->firma),
            'IdSolicitud' => $this->solicitudes->IdSolicitud,
            'IdTipoSolicitud' => $tipoSolicitud,
            'EstadoPro' => $this->EstadoPro,
            'nombreSolicitud' => $this->solicitudes->solicitudAnato->Descripcion ?? null,
            'IdAtencion' => $this->solicitudes->IdAtencion ?? null,
            'CodigoMuestra' => $this->solicitudes->CodigoMuestra,
            'IdUsuario' => $this->IdUsuario,
            'FechaRecepcion' => $this->FechaRecepcion ? $this->FechaRecepcion->format('Y-m-d H:i') : null,
            'nombreUsuario' => $this->usuario->Nombres . ' ' . $this->usuario->ApellidoPaterno . ' ' . $this->usuario->ApellidoMaterno,

            'detallesInf' => $tipoSolicitud == 3 ? [
                'MetodoEva' => $this->detalleCervicalInf->MetodoEva ?? null,
                'OrigenMuestra' => $this->detalleCervicalInf->OrigenMuestra ?? null,
                'CalidadMuestra' => $this->detalleCervicalInf->CalidadMuestra ?? null,
                'Interpretacion' => $this->detalleCervicalInf->Interpretacion ?? null,
                'OtrosHallazgos' => $this->detalleCervicalInf->OtrosHallazgos ?? null,
            ] : (in_array($tipoSolicitud, [1, 2, 6, 4, 5]) ? array_merge(
                [
                    'DescripcionMicro' => $this->detalleCitologiaInf->DescripcionMicro ?? null,
                    'DescripcionMacro' => $this->detalleCitologiaInf->DescripcionMacro ?? null,
                    'Diagnosticos' => $this->detalleCitologiaInf 
                        ? $this->detalleCitologiaInf->diagnosticosInf->map(function ($diagnostico) {
                            return [
                                'IdDiagnostico' => $diagnostico->IdDiagnostico ?? null,
                                'Codigo' => $diagnostico->Codigo ?? null,
                                'Descripcion' => $diagnostico->Descripcion ?? null,
                                'Tipo' => $diagnostico->Tipo ?? null,
                            ];
                        })->toArray() 
                        : [],
                ],
                in_array($tipoSolicitud, [1, 2, 6]) ? [
                    'DiagnosticosSoli' => $this->solicitudes && $this->solicitudes->detallesBiospia
                        ? $this->solicitudes->detallesBiospia->diagnosticos->map(function ($diagnostico) {
                            return [
                                'IdDiagnostico' => $diagnostico->IdDiagnostico ?? null,
                                'Codigo' => $diagnostico->Codigo ?? null,
                                'Descripcion' => $diagnostico->Descripcion ?? null,
                                'Tipo' => $diagnostico->Tipo ?? null,
                            ];
                        })->toArray() 
                        : [],
                ] : [],
                in_array($tipoSolicitud, [4, 5]) ? [
                    'RelatoEnf' => $this->solicitudes && $this->solicitudes->detalleCitologia 
                        ? $this->solicitudes->detalleCitologia->RelatoEnf ?? null 
                        : null,
                    'SintPrincipal' => $this->solicitudes && $this->solicitudes->detalleCitologia 
                        ? $this->solicitudes->detalleCitologia->SintPrincipal ?? null 
                        : null,
                ] : []
            ) : null),

        ];
    }

}
