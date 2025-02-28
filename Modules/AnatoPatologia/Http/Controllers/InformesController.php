<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Requests\InformesRequest;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Models\DetalleCervicalInforme;
use Modules\AnatoPatologia\Models\DetalleCitologiaInforme;
use Modules\AnatoPatologia\Models\Informes;

class InformesController extends Controller
{
    public function index(Request $request)
    {
        $data = Informes::with([
                'solicitudes.solicitudAnato', // Cargar Solicitud y TipoSolicitud
                'detalleCervicalInf', // Cargar DetalleCervicalInforme si existe
                'detalleCitologiaInf.diagnosticosInf',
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

    public function update(InformesRequest $request, Informes $informe)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar el estado del informe
            $informe->EstadoPro = $request->EstadoPro;
            $informe->save();
            $informe->IdTipoSolicitud = $request->input('IdTipoSolicitud');
            // Si la informe es de tipo 3, actualizar los detallesInf en DetalleCervical
            if ($informe->IdTipoSolicitud == 3) {
                $detallesInf = $request->input('detallesInf', []); // Usar un array vacío como valor predeterminado
                // dd('Datos de detallesInf recibidos:', $detallesInf); // Depuración con dd

                $detalleCervicalInf = DetalleCervicalInforme::where('IdInforme', $informe->IdInforme)->first();

                if ($detalleCervicalInf) {
                    // Actualizar detallesInf existentes
                    $detalleCervicalInf->update([
                        'MetodoEva' => $detallesInf['MetodoEva'] ?? null,
                        'OrigenMuestra' => $detallesInf['OrigenMuestra'] ?? null,
                        'CalidadMuestra' => $detallesInf['CalidadMuestra'] ?? null,
                        'Interpretacion' => $detallesInf['Interpretacion'] ?? null,
                        'OtrosHallazgos' => $detallesInf['OtrosHallazgos'] ?? null,
                    ]);
                    // dd('DetallesInf actualizados correctamente.'); // Depuración con dd
                } else {
                    // Crear un nuevo registro si no existe
                    DetalleCervicalInforme::create([
                        'IdInforme' => $informe->IdInforme,
                        'MetodoEva' => $detallesInf['MetodoEva'] ?? null,
                        'OrigenMuestra' => $detallesInf['OrigenMuestra'] ?? null,
                        'CalidadMuestra' => $detallesInf['CalidadMuestra'] ?? null,
                        'Interpretacion' => $detallesInf['Interpretacion'] ?? null,
                        'OtrosHallazgos' => $detallesInf['OtrosHallazgos'] ?? null,
                    ]);
                    // dd('DetallesInf creados correctamente.'); // Depuración con dd
                }
            }
            if (in_array($informe->IdTipoSolicitud, [1, 2, 4, 5, 6])) {
                $detallesInf = $request->input('detallesInf', []); // Usar un array vacío como valor predeterminado
                // dd('Datos de detallesInf recibidos:', $detallesInf); // Depuración con dd

                $detalleCitologiaInf = DetalleCitologiaInforme::where('IdInforme', $informe->IdInforme)->first();

                if ($detalleCitologiaInf) {
                    // Actualizar detallesInf existentes
                    $detalleCitologiaInf->update([
                        'DescripcionMicro' => $detallesInf['DescripcionMicro'] ?? null,
                        'DescripcionMacro' => $detallesInf['DescripcionMacro'] ?? null,
                    ]);

                    // Manejar los diagnósticos
                    if (isset($detallesInf['Diagnosticos']) && is_array($detallesInf['Diagnosticos'])) {
                        // Eliminar diagnósticos existentes (opcional, dependiendo de tu lógica)
                        $detalleCitologiaInf->diagnosticosInf()->delete();

                        // Crear nuevos diagnósticos
                        foreach ($detallesInf['Diagnosticos'] as $diagnosticoData) {
                            $detalleCitologiaInf->diagnosticosInf()->create([
                                'IdDiagnostico' => $diagnosticoData['IdDiagnostico'] ?? null,
                                'Codigo' => $diagnosticoData['Codigo'] ?? null,
                                'Descripcion' => $diagnosticoData['Descripcion'] ?? null,
                                'Tipo' => $diagnosticoData['Tipo'] ?? null,
                            ]);
                        }
                    }
                    // dd('DetallesInf actualizados correctamente.'); // Depuración con dd
                } else {
                    // Crear un nuevo registro si no existe
                    $detalleCitologiaInf = DetalleCitologiaInforme::create([
                        'IdInforme' => $informe->IdInforme,
                        'DescripcionMicro' => $detallesInf['DescripcionMicro'] ?? null,
                        'DescripcionMacro' => $detallesInf['DescripcionMacro'] ?? null,
                    ]);

                    // Manejar los diagnósticos
                    if (isset($detallesInf['Diagnosticos']) && is_array($detallesInf['Diagnosticos'])) {
                        foreach ($detallesInf['Diagnosticos'] as $diagnosticoData) {
                            $detalleCitologiaInf->diagnosticosInf()->create([
                                'IdDiagnostico' => $diagnosticoData['IdDiagnostico'] ?? null,
                                'Codigo' => $diagnosticoData['Codigo'] ?? null,
                                'Descripcion' => $diagnosticoData['Descripcion'] ?? null,
                                'Tipo' => $diagnosticoData['Tipo'] ?? null,
                            ]);
                        }
                    }
                    // dd('DetallesInf creados correctamente.'); // Depuración con dd
                }
            }

            DB::connection('sigh')->commit();
            $informe->load('detalleCervicalInf');
            // Devolver la respuesta con el objeto actualizado
            return response()->json([
                'message' => 'Informe actualizada con éxito',
                'data' => new InformesResource($informe),
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd('Error al actualizar el informe:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]); // Depuración con dd
        }
    }


    public function show(Informes $informe)
    {
        return new InformesResource($informe);
    }

    public function destroy(Informes $informe)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Verificar si existe la solicitud asociada
            if (!$informe->solicitudes) {
                throw new \Exception('No se encontró la solicitud asociada al informe.');
            }

            // Obtener el IdTipoSolicitud desde la solicitud asociada
            $tipoSoli = $informe->solicitudes->IdTipoSolicitud;
            // logger('IdTipoSolicitud:', ['IdTipoSolicitud' => $tipoSoli]); // Depuración

            // Eliminar detalles relacionados según el tipo de solicitud
            if ($tipoSoli == 3) {
                // Eliminar detalles de tipo cervical (DetalleCervicalInforme)
                if ($informe->detalleCervicalInf) {
                    $informe->detalleCervicalInf->delete(); // Eliminar el registro
                }
            } elseif (in_array($tipoSoli, [1, 2, 4, 5, 6])) {
                // Eliminar detalles de tipo citología (DetalleCitologiaInforme)
                if ($informe->detalleCitologiaInf) {
                    // Eliminar los diagnósticos relacionados
                    $informe->detalleCitologiaInf->diagnosticosInf()->delete();
                    // Eliminar el detalle de citología
                    $informe->detalleCitologiaInf->delete();
                }
            }

            // Eliminar el informe principal
            $informe->delete();

            // Cambiar el estado de la solicitud asociada a 0 (pendiente)
            $informe->solicitudes->Estado = 0; // Cambiar el estado a 0 (pendiente)
            $informe->solicitudes->save();

            DB::connection('sigh')->commit();

            return response()->json([
                'message' => 'Informe eliminado con éxito y solicitud marcada como pendiente',
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al eliminar el informe',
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
            $informe->update(['EstadoPro' => 2]);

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
            $informe->update(['EstadoPro' => 1]);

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
    public function revertirInforme($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Buscar el informe por su ID
            $informe = Informes::on('sigh')->find($id);

            if (!$informe) {
                return response()->json(['message' => 'Informe no encontrado'], 404);
            }

            // Validar que el informe esté en estado "En proceso" (1)
            if ($informe->EstadoPro != 1) {
                return response()->json(['message' => 'El INFORME no está en estado "En Proceso"'], 400);
            }

            // Cambiar el estado del informe a "Pendiente" (1)
            $informe->update(['EstadoPro' => 0]);

            // Obtener la solicitud asociada al informe
            $solicitud = $informe->solicitudes;

            if ($solicitud) {
                // Cambiar el estado de la solicitud a "Pendiente" (1)
                $solicitud->update(['Estado' => 0]);
            }

            DB::connection('sigh')->commit();

            // Devolver el informe actualizado
            return response()->json([
                'message' => 'Informe y solicitud revertidos correctamente a "PENDIENTE"',
                'data' => $informe,
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al REVERTIR el Informe',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
