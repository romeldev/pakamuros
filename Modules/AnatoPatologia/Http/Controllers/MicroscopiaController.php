<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Requests\InformesRequest;
use Modules\AnatoPatologia\Http\Requests\MicroscopiaRequest;
use Modules\AnatoPatologia\Http\Requests\SubprocesosRequest;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Http\Resources\SubprocesosResource;
use Modules\AnatoPatologia\Models\DetalleCervicalCambiosCel;
use Modules\AnatoPatologia\Models\DetalleCervicalInforme;
use Modules\AnatoPatologia\Models\DetalleCervicalOrganismo;
use Modules\AnatoPatologia\Models\Informes;
use Modules\AnatoPatologia\Models\InformesMacro;
use Modules\AnatoPatologia\Models\InformesMicro;
use Modules\AnatoPatologia\Models\Subprocesos;

class MicroscopiaController extends Controller
{
    public function index(Request $request)
    {
        $data = Informes::with([
                'solicitudes.solicitudAnato', // Cargar Solicitud y TipoSolicitud
                'informeMacro', // Cargar informeMacro si existe
                'informeMicro'
            ])
            ->where('EstadoPro', 1)
            ->when($request->IdInforme, function ($query) use ($request) {
                return $query->where('IdInforme', $request->IdInforme); // Corregido
            })
            // ->when(!$request->IdSolicitud && $request->IdAtencion, function ($query) use ($request) {
            //     return $query->where('IdAtencion', $request->IdAtencion);
            // })
            ->when($request->IdAtencion, function ($query) use ($request) {
                // Filtra los informes que pertenecen a las solicitudes de la atención especificada
                return $query->whereHas('solicitudes', function ($subQuery) use ($request) {
                    $subQuery->where('IdAtencion', $request->IdAtencion);
                });
            })

            ->paginate($request->itemsPerPage ?? 10);

        return InformesResource::collection($data);
    }

    public function update(MicroscopiaRequest $request, Informes $microscopia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar el estado del informe
            $microscopia->EstadoPro = $request->EstadoPro;
            $microscopia->EsPositivo = $request->EsPositivo;
            $microscopia->save();
            $microscopia->IdTipoSolicitud = $request->input('IdTipoSolicitud');

            // Si el informe es de tipo 1, 2, 3, 4, 5 o 6, actualizar detallesMicro
            if (in_array($microscopia->IdTipoSolicitud, [1, 2, 4, 5, 6])) {
                $detallesMicro = $request->input('detallesMicro', []); // Usar un array vacío como valor predeterminado

                // Buscar el registro de detallesMicro existente
                $detallesMicroModel = InformesMicro::where('IdInforme', $microscopia->IdInforme)->first();

                if ($detallesMicroModel) {
                    // Actualizar detallesMicro existentes
                    $detallesMicroModel->update([
                        'Descripcion' => $detallesMicro['Descripcion'] ?? null,
                    ]);

                    // Actualizar diagnósticos si existen
                    if (isset($detallesMicro['Diagnosticos'])) {
                        $this->actualizarDiagnosticos($detallesMicroModel, $detallesMicro['Diagnosticos']);
                    }
                } else {
                    // Crear un nuevo registro si no existe
                    $detallesMicroModel = InformesMicro::create([
                        'IdInforme' => $microscopia->IdInforme,
                        'Descripcion' => $detallesMicro['Descripcion'] ?? null,
                        'FechaRegistro' => now()->format('Y-m-d H:i'),
                        'IdUsuario' => auth()->id(), // ID del usuario autenticado
                    ]);

                    // Guardar diagnósticos si existen
                    if (isset($detallesMicro['Diagnosticos'])) {
                        $this->actualizarDiagnosticos($detallesMicroModel, $detallesMicro['Diagnosticos']);
                    }
                }
            }
            // Si el informe es de tipo 3, actualizar los detallesCervico en DetalleCervical
            if (in_array($microscopia->IdTipoSolicitud, [3])) {
                $detallesCervico = $request->input('detallesCervico', []); // Usar un array vacío como valor predeterminado
            
                // Buscar o crear el registro en DetalleCervicalInforme
                $detallesCervicoModel = DetalleCervicalInforme::where('IdInforme', $microscopia->IdInforme)->first();
            
                if ($detallesCervicoModel) {
                    // Actualizar detallesCervico existentes
                    $detallesCervicoModel->update([
                        'IdAnatoMetodoEvaluacion' => $detallesCervico['IdAnatoMetodoEvaluacion'] ?? null,
                        'IdAnatoOrigenMuestra' => $detallesCervico['IdAnatoOrigenMuestra'] ?? null,
                        'CalidadMuestra' => $detallesCervico['CalidadMuestra'] ?? null,
                        'MotivoSatis' => $detallesCervico['MotivoSatis'] ?? null,
                        'ComponenteEndo' => $detallesCervico['ComponenteEndo'] ?? null,
                        'Negativo' => $detallesCervico['Negativo'] ?? null,
                        'IdAnatoAnormalidades' => $detallesCervico['IdAnatoAnormalidades'] ?? null,
                        'OtrosHallazgos' => $detallesCervico['OtrosHallazgos'] ?? null,
                    ]);
            
                    // Si CalidadMuestra es 0, eliminar organismos y cambios celulares
                    if ($detallesCervico['CalidadMuestra'] == 0) {
                        // Eliminar organismos relacionados
                        $detallesCervicoModel->detalleOrganismos()->delete();
            
                        // Eliminar cambios celulares relacionados
                        $detallesCervicoModel->detallesCambiosCel()->delete();
            
                        // Establecer campos relacionados como nulos
                        $detallesCervicoModel->update([
                            'IdAnatoAnormalidades' => null,
                            'OtrosHallazgos' => null,
                        ]);
                    } else {
                        // Si CalidadMuestra es 1, manejar organismos y cambios celulares
                        if (isset($detallesCervico['IdAnatoOrganismos']) && is_array($detallesCervico['IdAnatoOrganismos'])) {
                            // Eliminar los organismos antiguos
                            $detallesCervicoModel->detalleOrganismos()->delete();
            
                            // Insertar los nuevos organismos
                            foreach ($detallesCervico['IdAnatoOrganismos'] as $organismo) {
                                DetalleCervicalOrganismo::create([
                                    'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                    'IdAnatoOrganismos' => $organismo,
                                ]);
                            }
                        }
            
                        if (isset($detallesCervico['IdAnatoCambiosCelulares']) && is_array($detallesCervico['IdAnatoCambiosCelulares'])) {
                            // Eliminar los cambios celulares antiguos
                            $detallesCervicoModel->detallesCambiosCel()->delete();
            
                            // Insertar los nuevos cambios celulares
                            foreach ($detallesCervico['IdAnatoCambiosCelulares'] as $cambioCel) {
                                DetalleCervicalCambiosCel::create([
                                    'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                    'IdAnatoCambiosCelulares' => $cambioCel,
                                ]);
                            }
                        }
                    }
                } else {
                    // Crear un nuevo registro si no existe
                    $detallesCervicoModel = DetalleCervicalInforme::create([
                        'IdInforme' => $microscopia->IdInforme,
                        'IdAnatoMetodoEvaluacion' => $detallesCervico['IdAnatoMetodoEvaluacion'] ?? null,
                        'IdAnatoOrigenMuestra' => $detallesCervico['IdAnatoOrigenMuestra'] ?? null,
                        'CalidadMuestra' => $detallesCervico['CalidadMuestra'] ?? null,
                        'MotivoSatis' => $detallesCervico['MotivoSatis'] ?? null,
                        'ComponenteEndo' => $detallesCervico['ComponenteEndo'] ?? null,
                        'Negativo' => $detallesCervico['Negativo'] ?? null,
                        'IdAnatoAnormalidades' => $detallesCervico['IdAnatoAnormalidades'] ?? null,
                        'OtrosHallazgos' => $detallesCervico['OtrosHallazgos'] ?? null,
                        'FechaRegistro' => now()->format('Y-m-d H:i'), // Fecha actual en formato 'YYYY-MM-DD HH:MM'
                        'IdUsuario' => auth()->id(), // ID del usuario autenticado
                    ]);
            
                    // Si CalidadMuestra es 1, manejar organismos y cambios celulares
                    if ($detallesCervico['CalidadMuestra'] == 1) {
                        if (isset($detallesCervico['IdAnatoOrganismos']) && is_array($detallesCervico['IdAnatoOrganismos'])) {
                            foreach ($detallesCervico['IdAnatoOrganismos'] as $organismo) {
                                DetalleCervicalOrganismo::create([
                                    'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                    'IdAnatoOrganismos' => $organismo,
                                ]);
                            }
                        }
            
                        if (isset($detallesCervico['IdAnatoCambiosCelulares']) && is_array($detallesCervico['IdAnatoCambiosCelulares'])) {
                            foreach ($detallesCervico['IdAnatoCambiosCelulares'] as $cambioCel) {
                                DetalleCervicalCambiosCel::create([
                                    'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                    'IdAnatoCambiosCelulares' => $cambioCel,
                                ]);
                            }
                        }
                    }
                }
            }

            DB::connection('sigh')->commit();
            $microscopia->load(['informeMicro', 'informeCervico']); // Cargar la relación informeMicro para la respuesta
            return response()->json([
                'message' => 'Informe actualizado con éxito',
                'data' => new InformesResource($microscopia),
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al actualizar el informe',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Método para actualizar los diagnósticos asociados a detallesMicro.
     */
    private function actualizarDiagnosticos(InformesMicro $detallesMicroModel, array $diagnosticos)
    {
        // Eliminar diagnósticos existentes
        $detallesMicroModel->diagnosticosInf()->delete();

        // Crear nuevos diagnósticos
        foreach ($diagnosticos as $diagnostico) {
            $detallesMicroModel->diagnosticosInf()->create([
                'IdDiagnostico' => $diagnostico['IdDiagnostico'],
                'Codigo' => $diagnostico['Codigo'],
                'Descripcion' => $diagnostico['Descripcion'],
                'Tipo' => $diagnostico['Tipo'],
            ]);
        }
    }


    public function show(Informes $microscopia)
    {
        return new InformesResource($microscopia);
    }

    public function destroy(Informes $microscopia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Verificar si existe la solicitud asociada
            if (!$microscopia->solicitudes) {
                throw new \Exception('No se encontró la solicitud asociada al informe.');
            }
            // Obtener el IdTipoSolicitud desde la solicitud asociada
            $tipoSoli = $microscopia->solicitudes->IdTipoSolicitud;
            // logger('IdTipoSolicitud:', ['IdTipoSolicitud' => $tipoSoli]); // Depuración

            // Eliminar detalles relacionados según el tipo de solicitud
            if (in_array($tipoSoli, [1, 2, 4, 5, 6])) {
                // Verificar si existe el informeMicro
                if ($microscopia->informeMicro) {
                    // Eliminar los detalles relacionados (diagnosticosInf)
                    $microscopia->informeMicro->diagnosticosInf()->delete();
    
                    // Eliminar el detalle de Cada informe en microscopia
                    $microscopia->informeMicro->delete();
                }
            }
            // Eliminar detalles relacionados según el tipo de solicitud
            if (in_array($tipoSoli, [3])) {
                // Verificar si existe el informeCervico
                if ($microscopia->informeCervico) {
                    // Eliminar los detalles relacionados (detalleOrganismos)
                    $microscopia->informeCervico->detalleOrganismos()->delete();
                    // Eliminar los detalles relacionados (detallesCambiosCel)
                    $microscopia->informeCervico->detallesCambiosCel()->delete();
    
                    // Eliminar el detalle de Cada informe en microscopia
                    $microscopia->informeCervico->delete();
                }
            }

            DB::connection('sigh')->commit();

            return response()->json([
                'message' => 'Microscopia y Diagnosticos eliminados con éxito',
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al eliminar los Microscopia y Diagnostico',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function finalizar($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Buscar el informe por su ID
            $informe = Informes::on('sigh')->find($id);

            if (!$informe) {
                return response()->json(['message' => 'Informe no encontrado'], 404);
            }

            // Validar que el informe esté en estado "En Proceso" (1)
            if ($informe->EstadoPro != 1) {
                return response()->json(['message' => 'El INFORME no está en estado "En Proceso"'], 400);
            }

            // Cambiar el estado del informe a "Finalizado" (2)
            $informe->update(['EstadoPro' => 2, 'UsuarioFinaliza' => auth()->id()]);
            // Obtener la solicitud asociada al informe
            $solicitud = $informe->solicitudes;

            if ($solicitud) {
                // Cambiar el estado de la solicitud a "Finalizado" (2)
                $solicitud->update(['Estado' => 2]);
            }

            DB::connection('sigh')->commit();

            // Devolver el informe actualizado
            return response()->json([
                'message' => 'Informe y solicitud finalizados correctamente',
                'data' => $informe,
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al procesar el Informe',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function revertirResultado($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Buscar el informe por su ID
            $informe = Informes::on('sigh')->find($id);

            if (!$informe) {
                return response()->json(['message' => 'Informe no encontrado'], 404);
            }

            // Validar que el informe esté en estado "Finalizado" (2)
            if ($informe->EstadoPro != 2) {
                return response()->json(['message' => 'El INFORME no está en estado "Finalizado"'], 400);
            }

            // Cambiar el estado del informe a "En Proceso" (1)
            $informe->update(['EstadoPro' => 1, 'UsuarioFinaliza' => null]);
            // Obtener la solicitud asociada al informe
            $solicitud = $informe->solicitudes;

            if ($solicitud) {
                // Cambiar el estado de la solicitud a "En Proceso" (1)
                $solicitud->update(['Estado' => 1]);
            }

            DB::connection('sigh')->commit();

            // Devolver el informe actualizado
            return response()->json([
                'message' => 'Informe y solicitud revertidos correctamente a "EN PROCESO"',
                'data' => $informe,
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al procesar el Informe',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
