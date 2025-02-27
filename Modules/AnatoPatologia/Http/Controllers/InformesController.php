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
            ])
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
                        'DiagnosticoInf' => $detallesInf['DiagnosticoInf'] ?? null,
                        'DescripcionMicro' => $detallesInf['DescripcionMicro'] ?? null,
                        'DescripcionMacro' => $detallesInf['DescripcionMacro'] ?? null,
                    ]);
                    // dd('DetallesInf actualizados correctamente.'); // Depuración con dd
                } else {
                    // Crear un nuevo registro si no existe
                    DetalleCitologiaInforme::create([
                        'IdInforme' => $informe->IdInforme,
                        'DiagnosticoInf' => $detallesInf['DiagnosticoInf'] ?? null,
                        'DescripcionMicro' => $detallesInf['DescripcionMicro'] ?? null,
                        'DescripcionMacro' => $detallesInf['DescripcionMacro'] ?? null,
                    ]);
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

    public function destroy(Solicitudes $solicitude)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Eliminar detalles relacionados según el tipo de solicitud
            if ($solicitude->IdTipoSolicitud == 3) {
                // Eliminar detalles de DetalleCervical
                DetalleCervical::where('IdSolicitud', $solicitude->IdSolicitud)->delete();
            } elseif (in_array($solicitude->IdTipoSolicitud, [4, 5])) {
                // Eliminar detalles de DetalleCitologia y sus exámenes
                $detalleCitologia = DetalleCitologia::where('IdSolicitud', $solicitude->IdSolicitud)->first();
                if ($detalleCitologia) {
                    $detalleCitologia->examenes()->delete(); // Eliminar exámenes relacionados
                    $detalleCitologia->delete(); // Eliminar el detalle de citología
                }
            } elseif (in_array($solicitude->IdTipoSolicitud, [1, 2, 6])) {
                // Eliminar detalles de DetalleBiopsia y sus diagnósticos
                $detallesBiospia = DetalleBiopsia::where('IdSolicitud', $solicitude->IdSolicitud)->first();
                if ($detallesBiospia) {
                    $detallesBiospia->diagnosticos()->delete(); // Eliminar diagnósticos relacionados
                    $detallesBiospia->delete(); // Eliminar el detalle de biopsia
                }
            }

            // Eliminar la solicitud
            $solicitude->delete();

            DB::connection('sigh')->commit();

            // Devolver una respuesta de éxito
            return response()->json([
                'message' => 'Solicitud eliminada con éxito',
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'error' => 'Error al eliminar la solicitud',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

}
