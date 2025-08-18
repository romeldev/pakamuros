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
        $usuarioMacro = $this->informeMacro->usuarioMacro->ApellidosNombres ?? null;
        $fechaMacro = isset($this->informeMacro->FechaRegistro) 
            ? \Carbon\Carbon::parse($this->informeMacro->FechaRegistro)->format('Y-m-d H:i') 
            : null;

        $usuarioMicro = $this->informeMicro->usuarioMicro->ApellidosNombres ?? null;
        $fechaMicro = isset($this->informeMicro->FechaRegistro) 
            ? \Carbon\Carbon::parse($this->informeMicro->FechaRegistro)->format('Y-m-d H:i') 
            : null;
        $fechaCervico = isset($this->informeCervico->FechaRegistro) 
            ? \Carbon\Carbon::parse($this->informeCervico->FechaRegistro)->format('Y-m-d H:i') 
            : null;
            $fechaTejido = isset($this->subprocesos->FechaTejido) 
            ? \Carbon\Carbon::parse($this->subprocesos->FechaTejido)->format('Y-m-d H:i') 
            : null;
            $fechaInclusion = isset($this->subprocesos->FechaInclusion) 
            ? \Carbon\Carbon::parse($this->subprocesos->FechaInclusion)->format('Y-m-d H:i') 
            : null;
            $fechaCorte = isset($this->subprocesos->FechaCorte) 
            ? \Carbon\Carbon::parse($this->subprocesos->FechaCorte)->format('Y-m-d H:i') 
            : null;
            $fechaColoracion = isset($this->subprocesos->FechaColoracion) 
            ? \Carbon\Carbon::parse($this->subprocesos->FechaColoracion)->format('Y-m-d H:i') 
            : null;
            $fechaPrelectura = isset($this->subprocesos->FechaLamina) 
            ? \Carbon\Carbon::parse($this->subprocesos->FechaLamina)->format('Y-m-d H:i') 
            : null;
            $fechaLamina = isset($this->subprocesos->FechaPrelectura) 
            ? \Carbon\Carbon::parse($this->subprocesos->FechaPrelectura)->format('Y-m-d H:i') 
            : null;


        return [
            'IdInforme' => $this->IdInforme,
            'Firma' => FirmaResource::make($this->firma),
            'IdSolicitud' => $this->solicitudes->IdSolicitud,
            'IdTipoSolicitud' => $tipoSolicitud,
            'FechaSolicitud' => $this->solicitudes->FechaRegistro ? $this->solicitudes->FechaRegistro->format('Y-m-d H:i') : null,
            'UsuarioSolicitud' => $this->solicitudes->usuario->ApellidosNombres ?? null,
            'EstadoPro' => $this->EstadoPro,
            'nombreSolicitud' => $this->solicitudes->solicitudAnato->Descripcion ?? null,
            'nombrePieza' => $this->solicitudes->biopsiaPieza->Descripcion ?? null,
            'IdAtencion' => $this->solicitudes->IdAtencion ?? null,
            'Paciente' => $this->solicitudes->atencionAnato->paciente->ApellidosNombres ?? null,
            'NroHistoria' => $this->solicitudes->atencionAnato->paciente->NroDocumento ?? null,
            'NroArchivo' => $this->solicitudes->atencionAnato->paciente->NroHistoriaClinica ?? null,
            'ServicioOrigen' => $this->solicitudes->atencionAnato->servicioIngreso->Nombre ?? null,
            'CodigoMuestra' => $this->solicitudes->CodigoMuestra,
            'IdUsuario' => $this->IdUsuario,
            'EsPositivo' => $this->EsPositivo ?? null,
            'UsuarioFinaliza' => $this->usuarioFin->ApellidosNombres ?? null,
            'FechaFinaliza' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i') : null,
            'FechaRecepcion' => $this->FechaRecepcion ? $this->FechaRecepcion->format('Y-m-d H:i') : null,
            'nombreUsuario' => $this->usuario->ApellidosNombres ?? null,

            'detallesInf' => array_merge(
                // Campos comunes para todos los tipos de solicitud (1 al 6)
                [
                    // Agregar diagnósticos de manera específica para la solicitud actual
                    'DiagnosticosSoli' => $this->solicitudes && $this->solicitudes->atencionAnato
                        ? $this->solicitudes->atencionAnato->diagnosticos
                            ->filter(function ($diagnostico) {
                                // Filtrar solo el diagnóstico asociado a la solicitud actual
                                return $diagnostico->IdDiagnostico == $this->solicitudes->IdDiagnostico;
                            })
                            ->map(function ($diagnostico) {
                                return [
                                    'IdDiagnostico' => $diagnostico->IdDiagnostico ?? null,
                                    'Codigo' => $diagnostico->diagnostico->CodigoCIE10 ?? null,
                                    'Descripcion' => $diagnostico->diagnostico->Descripcion ?? null,
                                    'Tipo' => $diagnostico->tipo->Descripcion ?? null,
                                ];
                            })
                            ->values() // Reindexar el array
                            ->toArray()
                        : [],
                ],
                // Campos específicos para los tipos 1, 2, 6, 4, 5
                in_array($tipoSolicitud, [1, 2, 6, 4, 5]) ? [
                    'Descripcion' => $this->informeMacro->Descripcion ?? null,
                    'UsuarioMacro' => $this->informeMacro->IdUsuario ?? null,
                    'UsuarioDescribe' => $usuarioMacro ?? null,
                    'FechaDescripcion' => $fechaMacro ?? null,
                ] : [],
                // Campos específicos para el tipo 3
                $tipoSolicitud == 3 ? [
                    'SintomaActual' => $this->solicitudes->detalleCervical->Sintomas ?? null,
                ] : [],
                // Campos específicos para los tipos 4 y 5
                in_array($tipoSolicitud, [4, 5]) ? [
                    'RelatoEnf' => $this->solicitudes && $this->solicitudes->detalleCitologia 
                        ? $this->solicitudes->detalleCitologia->RelatoEnf ?? null 
                        : null,
                    'SintPrincipal' => $this->solicitudes && $this->solicitudes->detalleCitologia 
                        ? $this->solicitudes->detalleCitologia->SintPrincipal ?? null 
                        : null,
                ] : []
            ),
            'detallesSub' => (in_array($tipoSolicitud, [1, 2, 3, 6, 4, 5]) ? array_merge(
                [
                    'IdInforme' => $this->IdInforme,
                    // 'IdSubproceso' => $this->subprocesos->IdSubproceso ?? null,

                    'Tejido' => $this->subprocesos->Tejido ?? null,
                    'FechaTejido' => $fechaTejido ?? null,
                    // ? $this->FechaTejido->format('Y-m-d H:i') : null,
                    'UsuarioTejido' => $this->subprocesos->UsuarioTejido ?? null,
                    'UserTejido' => $this->subprocesos->usuarioTejido->ApellidosNombres ?? null,

                    'Inclusion' => $this->subprocesos->Inclusion ?? null,
                    'FechaInclusion' => $fechaInclusion ?? null,
                    // ? $this->FechaInclusion->format('Y-m-d H:i') : null,
                    'UsuarioInclusion' => $this->subprocesos->UsuarioInclusion ?? null,
                    'UserInclusion' => $this->subprocesos->usuarioInclusion->ApellidosNombres ?? null,

                    'Corte' => $this->subprocesos->Corte ?? null,
                    'FechaCorte' => $fechaCorte ?? null,
                    // ? $this->FechaCorte->format('Y-m-d H:i') : null,
                    'UsuarioCorte' => $this->subprocesos->UsuarioCorte ?? null,
                    'UserCorte' => $this->subprocesos->usuarioCorte->ApellidosNombres ?? null,
                    
                    'Coloracion' => $this->subprocesos->Coloracion ?? null,
                    'FechaColoracion' => $fechaColoracion ?? null,
                    // ? $this->FechaColoracion->format('Y-m-d H:i') : null,
                    'UsuarioColoracion' => $this->subprocesos->UsuarioColoracion ?? null,
                    'UserColor' => $this->subprocesos->usuarioColor->ApellidosNombres ?? null,

                    'Lamina' => $this->subprocesos->Lamina ?? null,
                    'FechaLamina' => $fechaPrelectura ?? null,
                    // ? $this->FechaLamina->format('Y-m-d H:i') : null,
                    'UsuarioLamina' => $this->subprocesos->UsuarioLamina ?? null,
                    'UserLamina' => $this->subprocesos->usuarioLamina->ApellidosNombres ?? null,

                    'Prelectura' => $this->subprocesos->Prelectura ?? null,
                    'FechaPrelectura' => $fechaLamina ?? null,
                    'DescripcionPrelectura' => $this->subprocesos->DescripcionPrelectura ?? null,
                    // ? $this->FechaPrelectura->format('Y-m-d H:i') : null,
                    'UsuarioPrelectura' => $this->subprocesos->UsuarioPrelectura ?? null,
                    'UserLectura' => $this->subprocesos->usuarioLectura->ApellidosNombres ?? null,
                ],
            ) : null),
            'detallesMicro' => (in_array($tipoSolicitud, [1, 2, 3, 6, 4, 5]) ? array_merge(
                [   
                    'IdInforme' => $this->IdInforme,
                    'SintomaActual' => $this->solicitudes->detalleCervical->Sintomas ?? null,
                    'Descripcion' => $this->informeMicro->Descripcion ?? null,
                    'UsuarioDescribe' => $usuarioMicro ?? null,
                    'UsuarioMicro' => $this->informeMicro->IdUsuario ?? null,
                    'FechaRegistro' => $fechaMicro ?? null,
                    'Diagnosticos' => $this->informeMicro ? $this->informeMicro->diagnosticosInf->map(function ($diagnostico) {
                        return [
                            'IdDiagnostico' => $diagnostico->IdDiagnostico,
                            'Codigo' => $diagnostico->Codigo,
                            'Descripcion' => $diagnostico->Descripcion,
                            'Tipo' => $diagnostico->Tipo,
                        ];
                    }) : [],
                ],
                [
                    // Agregar diagnósticos de manera específica para la solicitud actual
                    'DiagnosticosSoli' => $this->solicitudes && $this->solicitudes->atencionAnato
                        ? $this->solicitudes->atencionAnato->diagnosticos
                            ->filter(function ($diagnostico) {
                                // Filtrar solo el diagnóstico asociado a la solicitud actual
                                return $diagnostico->IdDiagnostico == $this->solicitudes->IdDiagnostico;
                            })
                            ->map(function ($diagnostico) {
                                return [
                                    'IdDiagnostico' => $diagnostico->IdDiagnostico ?? null,
                                    'Codigo' => $diagnostico->diagnostico->CodigoCIE10 ?? null,
                                    'Descripcion' => $diagnostico->diagnostico->Descripcion ?? null,
                                    'Tipo' => $diagnostico->tipo->Descripcion ?? null,
                                ];
                            })
                            ->values() // Reindexar el array
                            ->toArray()
                        : [],
                ],
                in_array($tipoSolicitud, [4, 5]) ? [
                    'RelatoEnf' => $this->solicitudes && $this->solicitudes->detalleCitologia 
                        ? $this->solicitudes->detalleCitologia->RelatoEnf ?? null 
                        : null,
                    'SintPrincipal' => $this->solicitudes && $this->solicitudes->detalleCitologia 
                        ? $this->solicitudes->detalleCitologia->SintPrincipal ?? null 
                        : null,
                ] : []
            ) : null),
            'detallesCervico' => (in_array($tipoSolicitud, [3]) ? [
                'IdInforme' => $this->IdInforme,
                'IdAnatoMetodoEvaluacion' => $this->informeCervico->IdAnatoMetodoEvaluacion ?? null,
                'IdAnatoOrigenMuestra' => $this->informeCervico->IdAnatoOrigenMuestra ?? null,
                'CalidadMuestra' => $this->informeCervico->CalidadMuestra ?? null,
                'Negativo' => $this->informeCervico->Negativo ?? null,
                'MotivoSatis' => $this->informeCervico->MotivoSatis ?? null,
                'ComponenteEndo' => $this->informeCervico->ComponenteEndo ?? null,
                'IdAnatoAnormalidades' => $this->informeCervico->IdAnatoAnormalidades ?? null,
                'OtrosHallazgos' => $this->informeCervico->OtrosHallazgos ?? null,
                'UserCervico' => $this->informeCervico->IdUsuario ?? null,
                'UsuarioCervico' => $this->informeCervico->usuarioCervico->ApellidosNombres ?? null,
                'FechaCervico' => $fechaCervico ?? null,
                'IdAnatoOrganismos' => $this->informeCervico && $this->informeCervico->detalleOrganismos
                    ? $this->informeCervico->detalleOrganismos->pluck('IdAnatoOrganismos')->toArray()
                    : [],
                'IdAnatoCambiosCelulares' => $this->informeCervico && $this->informeCervico->detallesCambiosCel
                    ? $this->informeCervico->detallesCambiosCel->pluck('IdAnatoCambiosCelulares')->toArray()
                    : [],
            ] : null),
        ];
    }

}
