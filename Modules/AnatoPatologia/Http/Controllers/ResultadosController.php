<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Requests\InformesRequest;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Models\DetalleCervicalCambiosCel;
use Modules\AnatoPatologia\Models\DetalleCervicalInforme;
use Modules\AnatoPatologia\Models\DetalleCervicalOrganismo;
use Modules\AnatoPatologia\Models\Informes;

class ResultadosController extends Controller
{
    public function index(Request $request)
    {
        $data = Informes::with([
                'solicitudes.solicitudAnato', // Cargar Solicitud y TipoSolicitud
                'informeCervico', // Cargar DetalleCervicalInforme si existe
                // 'informeCervico.diagnosticosInf',
            ])
            ->where('EstadoPro', 2)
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

    public function show(Informes $informe)
    {
        return new InformesResource($informe);
    }
    public function update(InformesRequest $request, Informes $resultado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar el estado del informe
            $resultado->EstadoPro = $request->EstadoPro;
            $resultado->save();
            $resultado->IdTipoSolicitud = $request->input('IdTipoSolicitud');
    
            // Si el informe es de tipo 3, actualizar los detallesCervico en DetalleCervical
            if (in_array($resultado->IdTipoSolicitud, [3])) {
                $detallesCervico = $request->input('detallesCervico', []); // Usar un array vacío como valor predeterminado
    
                // Buscar o crear el registro en DetalleCervicalInforme
                $detallesCervicoModel = DetalleCervicalInforme::where('IdInforme', $resultado->IdInforme)->first();
    
                if ($detallesCervicoModel) {
                    // Actualizar detallesCervico existentes
                    $detallesCervicoModel->update([
                        'IdAnatoMetodoEvaluacion' => $detallesCervico['IdAnatoMetodoEvaluacion'] ?? null,
                        'OrigenMuestra' => $detallesCervico['OrigenMuestra'] ?? null,
                        'CalidadMuestra' => $detallesCervico['CalidadMuestra'] ?? null,
                        'MotivoSatis' => $detallesCervico['MotivoSatis'] ?? null,
                        'ComponenteEndo' => $detallesCervico['ComponenteEndo'] ?? null,
                        'IdAnatoAnormalidades' => $detallesCervico['IdAnatoAnormalidades'] ?? null,
                        'OtrosHallazgos' => $detallesCervico['OtrosHallazgos'] ?? null,
                    ]);
    
                    // Manejar los organismos seleccionados (para actualización)
                    if (isset($detallesCervico['IdAnatoOrganismos']) && is_array($detallesCervico['IdAnatoOrganismos'])) {
                        // Eliminar los organismos antiguos
                        $detallesCervicoModel->detalleOrganismos()->delete();
    
                        // Insertar los nuevos organismos
                        foreach ($detallesCervico['IdAnatoOrganismos'] as $organismo) {
                            DetalleCervicalOrganismo::create([
                                'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                'IdAnatoOrganismos' => $organismo, // Nombre de la columna en la tabla
                            ]);
                        }
                    }
    
                    // Manejar los cambios celulares seleccionados (para actualización)
                    if (isset($detallesCervico['IdAnatoCambiosCelulares']) && is_array($detallesCervico['IdAnatoCambiosCelulares'])) {
                        // Eliminar los cambios celulares antiguos
                        $detallesCervicoModel->detallesCambiosCel()->delete();
    
                        // Insertar los nuevos cambios celulares
                        foreach ($detallesCervico['IdAnatoCambiosCelulares'] as $cambioCel) {
                            DetalleCervicalCambiosCel::create([
                                'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                'IdAnatoCambiosCelulares' => $cambioCel, // Nombre de la columna en la tabla
                            ]);
                        }
                    }
                } else {
                    // Crear un nuevo registro si no existe
                    $detallesCervicoModel = DetalleCervicalInforme::create([
                        'IdInforme' => $resultado->IdInforme,
                        'IdAnatoMetodoEvaluacion' => $detallesCervico['IdAnatoMetodoEvaluacion'] ?? null,
                        'OrigenMuestra' => $detallesCervico['OrigenMuestra'] ?? null,
                        'CalidadMuestra' => $detallesCervico['CalidadMuestra'] ?? null,
                        'MotivoSatis' => $detallesCervico['MotivoSatis'] ?? null,
                        'ComponenteEndo' => $detallesCervico['ComponenteEndo'] ?? null,
                        'IdAnatoAnormalidades' => $detallesCervico['IdAnatoAnormalidades'] ?? null,
                        'OtrosHallazgos' => $detallesCervico['OtrosHallazgos'] ?? null,
                        'FechaRegistro' => now()->format('Y-m-d H:i'), // Fecha actual en formato 'YYYY-MM-DD HH:MM'
                        'IdUsuario' => auth()->id(), // ID del usuario autenticado
                    ]);
    
                    // Manejar los organismos seleccionados (si existen)
                    if (isset($detallesCervico['IdAnatoOrganismos']) && is_array($detallesCervico['IdAnatoOrganismos'])) {
                        foreach ($detallesCervico['IdAnatoOrganismos'] as $organismo) {
                            DetalleCervicalOrganismo::create([
                                'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                'IdAnatoOrganismos' => $organismo, // Nombre de la columna en la tabla
                            ]);
                        }
                    }
    
                    // Manejar los cambios celulares seleccionados (si existen)
                    if (isset($detallesCervico['IdAnatoCambiosCelulares']) && is_array($detallesCervico['IdAnatoCambiosCelulares'])) {
                        foreach ($detallesCervico['IdAnatoCambiosCelulares'] as $cambioCel) {
                            DetalleCervicalCambiosCel::create([
                                'IdCervicalInforme' => $detallesCervicoModel->IdCervicalInforme,
                                'IdAnatoCambiosCelulares' => $cambioCel, // Nombre de la columna en la tabla
                            ]);
                        }
                    }
                }
            }
    
            DB::connection('sigh')->commit();
            $resultado->load('informeCervico');
    
            // Devolver la respuesta con el objeto actualizado
            return response()->json([
                'message' => 'Informe Cervico Vaginal Actualizado con éxito',
                'data' => new InformesResource($resultado),
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al actualizar el informe Cervico Vaginal',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function destroy(Informes $resultado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Verificar si existe la solicitud asociada
            if (!$resultado->solicitudes) {
                throw new \Exception('No se encontró la solicitud asociada al informe.');
            }
            // Obtener el IdTipoSolicitud desde la solicitud asociada
            $tipoSoli = $resultado->solicitudes->IdTipoSolicitud;
            // logger('IdTipoSolicitud:', ['IdTipoSolicitud' => $tipoSoli]); // Depuración

            // Eliminar detalles relacionados según el tipo de solicitud
            if (in_array($tipoSoli, [3])) {
                // Verificar si existe el informeCervico
                if ($resultado->informeCervico) {
                    // Eliminar los detalles relacionados (detalleOrganismos)
                    $resultado->informeCervico->detalleOrganismos()->delete();
                    // Eliminar los detalles relacionados (detallesCambiosCel)
                    $resultado->informeCervico->detallesCambiosCel()->delete();
    
                    // Eliminar el detalle de Cada informe en resultado
                    $resultado->informeCervico->delete();
                }
            }

            DB::connection('sigh')->commit();

            return response()->json([
                'message' => 'Detalles de CCV eliminados con éxito',
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'message' => 'Error al eliminar Detalles de CCV',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function informeCervico(Informes $informe, Request $request)
    {
        $view = view('anatopatologia::reports.resultados.cervico', compact('informe'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $informe->solicitudes->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function informeCitologia(Informes $informe, Request $request)
    {
        $view = view('anatopatologia::reports.resultados.citologia', compact('informe'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $informe->solicitudes->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

}
