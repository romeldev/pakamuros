<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Requests\SolicitudesRequest;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Http\Resources\SolicitudesResource;
use Modules\AnatoPatologia\Models\DetalleBiopsia;
use Modules\AnatoPatologia\Models\DetalleCervical;
use Modules\AnatoPatologia\Models\DetalleCitologia;
use Modules\AnatoPatologia\Models\DetalleDiagnostico;
use Modules\AnatoPatologia\Models\ExamenCitologia;
use Modules\AnatoPatologia\Models\Informes;
use Modules\AnatoPatologia\Models\Solicitudes;

class SolicitudesController extends Controller
{
    public function index(Request $request)
    {
        $data = Solicitudes::query()
            // ->where('Estado', 0)
            ->when($request->IdSolicitud, function ($query) use ($request) {
                return $query->where('IdSolicitud', $request->IdSolicitud);
            })
            ->when(!$request->IdSolicitud && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->paginate($request->itemsPerPage ?? 10);

        return SolicitudesResource::collection($data);
    }


    public function store(SolicitudesRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Crear la solicitud
            $solicitud = new Solicitudes();
            $solicitud->IdAtencion = $request->IdAtencion;
            $solicitud->CodigoMuestra = $request->CodigoMuestra;
            $solicitud->IdTipoSolicitud = $request->IdTipoSolicitud;
            $solicitud->Estado = $request->Estado;
            $solicitud->FechaRegistro = now()->format('Y-m-d H:i');
            $solicitud->IdUsuario = auth()->id();
            $solicitud->save();

            // Verificar si es una solicitud tipo 3 para guardar en DetalleCervical
            if ($solicitud->IdTipoSolicitud == 3) {
                $detalles = $request->input('detalles');

                $detalleCervical = new DetalleCervical();
                $detalleCervical->IdSolicitud = $solicitud->IdSolicitud; // Relación con la solicitud
                $detalleCervical->UltimaRegla = $detalles['UltimaRegla'] ?? null;
                $detalleCervical->Embarazada = $detalles['Embarazada'] ?? null;
                $detalleCervical->UsaAnti = $detalles['UsaAnti'] ?? null;
                $detalleCervical->NombreAnti = $detalles['UsaAnti'] == 1 ? ($detalles['NombreAnti'] ?? null) : null;
                $detalleCervical->Sintomas = $detalles['Sintomas'] ?? null;
                $detalleCervical->Colposcopia = $detalles['Colposcopia'] ?? null;
                $detalleCervical->FechaColposcopia = $detalles['Colposcopia'] == 1 ? ($detalles['FechaColposcopia'] ?? null) : null;
                $detalleCervical->ResulColposcopia = $detalles['Colposcopia'] == 1 ? ($detalles['ResulColposcopia'] ?? null) : null;
                $detalleCervical->Hallazgos = ($detalles['Colposcopia'] == 1 && $detalles['ResulColposcopia'] == 0) ? ($detalles['Hallazgos'] ?? null) : null;
                $detalleCervical->save();
            }
            // 3️⃣ Si es tipo 4 o 5 (Citología), guardar en `DetalleCitologia`
            if (in_array($solicitud->IdTipoSolicitud, [4, 5])) {
                $detalles = $request->input('detalles');

                $detalleCitologia = new DetalleCitologia();
                $detalleCitologia->IdSolicitud = $solicitud->IdSolicitud;
                $detalleCitologia->TiempoEnf = $detalles['TiempoEnf'] ?? null;
                $detalleCitologia->SintPrincipal = $detalles['SintPrincipal'] ?? null;
                $detalleCitologia->RelatoEnf = $detalles['RelatoEnf'] ?? null;
                $detalleCitologia->save();

                // 4️⃣ Guardar los exámenes asociados en `ExamenesCitologia`
                if (!empty($detalles['Examenes'])) {
                    foreach ($detalles['Examenes'] as $examen) {
                        $examenCitologia = new ExamenCitologia();
                        $examenCitologia->IdAnatoDetalleCitologia = $detalleCitologia->IdAnatoDetalleCitologia;
                        $examenCitologia->IdTipoExamen = $examen['IdTipoExamen'];
                        $examenCitologia->Descripcion = $examen['Descripcion'];
                        $examenCitologia->Comentario = $examen['Comentario'] ?? null;
                        $examenCitologia->save();
                    }
                }
            }
            if (in_array($solicitud->IdTipoSolicitud, [1, 2, 6])) {
                $detalles = $request->input('detalles');

                $detallesBiospia = new DetalleBiopsia();
                $detallesBiospia->IdSolicitud = $solicitud->IdSolicitud;
                $detallesBiospia->MotivoEstudio = $detalles['MotivoEstudio'] ?? null;
                $detallesBiospia->DatosClinicos = $detalles['DatosClinicos'] ?? null;
                $detallesBiospia->DatosMuestra = $detalles['DatosMuestra'] ?? null;
                $detallesBiospia->save();

                // 4️⃣ Guardar los exámenes asociados en `DiagnosticosCitologia`
                if (!empty($detalles['Diagnosticos'])) {
                    foreach ($detalles['Diagnosticos'] as $diagnostico) {
                        $detalleDiagnostico = new DetalleDiagnostico();
                        $detalleDiagnostico->IdAnatoDetalleBiopsia = $detallesBiospia->IdAnatoDetalleBiopsia;
                        $detalleDiagnostico->IdDiagnostico = $diagnostico['IdDiagnostico'];
                        $detalleDiagnostico->Descripcion = $diagnostico['Descripcion'];
                        $detalleDiagnostico->Codigo = $diagnostico['Codigo'];
                        $detalleDiagnostico->Tipo = $diagnostico['Tipo'] ?? null;
                        $detalleDiagnostico->save();
                    }
                }
            }

            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Solicitud creada con éxito'], 201);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al crear la solicitud', 'message' => $e->getMessage()], 500);
        }
    }


    public function update(SolicitudesRequest $request, Solicitudes $solicitude)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar solo los campos permitidos
            $solicitude->IdAtencion = $request->IdAtencion;
            $solicitude->CodigoMuestra = $request->CodigoMuestra;
            $solicitude->Estado = $request->Estado;
            $solicitude->save();

            // Si la solicitude es de tipo 3, actualizar los detalles en DetalleCervical
            if ($solicitude->IdTipoSolicitud == 3) {
                $detalles = $request->input('detalles');

                $detalleCervical = DetalleCervical::where('IdSolicitud', $solicitude->IdSolicitud)->first();

                if ($detalleCervical) {
                    // Actualizar detalles existentes
                    $detalleCervical->UltimaRegla = $detalles['UltimaRegla'] ?? null;
                    $detalleCervical->Embarazada = $detalles['Embarazada'] ?? null;
                    $detalleCervical->UsaAnti = $detalles['UsaAnti'] ?? null;
                    $detalleCervical->NombreAnti = $detalles['UsaAnti'] == 1 ? ($detalles['NombreAnti'] ?? null) : null;
                    $detalleCervical->Sintomas = $detalles['Sintomas'] ?? null;
                    $detalleCervical->Colposcopia = $detalles['Colposcopia'] ?? null;
                    $detalleCervical->FechaColposcopia = $detalles['Colposcopia'] == 1 ? ($detalles['FechaColposcopia'] ?? null) : null;
                    $detalleCervical->ResulColposcopia = $detalles['Colposcopia'] == 1 ? ($detalles['ResulColposcopia'] ?? null) : null;
                    $detalleCervical->Hallazgos = ($detalles['Colposcopia'] == 1 && $detalles['ResulColposcopia'] == 0) ? ($detalles['Hallazgos'] ?? null) : null;
                    $detalleCervical->save();
                }
            }

            // Si es tipo 4 o 5 (Citología), actualizar en `DetalleCitologia`
            if (in_array($solicitude->IdTipoSolicitud, [4, 5])) {
                $detalles = $request->input('detalles');

                $detalleCitologia = DetalleCitologia::where('IdSolicitud', $solicitude->IdSolicitud)->first();

                if ($detalleCitologia) {
                    $detalleCitologia->TiempoEnf = $detalles['TiempoEnf'] ?? null;
                    $detalleCitologia->SintPrincipal = $detalles['SintPrincipal'] ?? null;
                    $detalleCitologia->RelatoEnf = $detalles['RelatoEnf'] ?? null;
                    $detalleCitologia->save();

                    // Sincronizar exámenes
                    if (!empty($detalles['Examenes'])) {
                        $examenesEnviados = collect($detalles['Examenes']);
                        $examenesExistentes = $detalleCitologia->examenes;

                        // Eliminar exámenes que ya no están en la lista enviada
                        $examenesExistentes->each(function ($examen) use ($examenesEnviados) {
                            if (!$examenesEnviados->contains('IdTipoExamen', $examen->IdTipoExamen)) {
                                $examen->delete();
                            }
                        });

                        // Actualizar o crear nuevos exámenes
                        foreach ($examenesEnviados as $examen) {
                            $examenCitologia = ExamenCitologia::updateOrCreate(
                                [
                                    'IdAnatoDetalleCitologia' => $detalleCitologia->IdAnatoDetalleCitologia,
                                    'IdTipoExamen' => $examen['IdTipoExamen'],
                                ],
                                [
                                    'Descripcion' => $examen['Descripcion'],
                                    'Comentario' => $examen['Comentario'] ?? null,
                                ]
                            );
                        }
                    } else {
                        // Si no se enviaron exámenes, eliminar todos los existentes
                        $detalleCitologia->examenes()->delete();
                    }
                }
            }

            // Si es tipo 1, 2 o 6 (Biopsia), actualizar en `DetalleBiopsia`
            if (in_array($solicitude->IdTipoSolicitud, [1, 2, 6])) {
                $detalles = $request->input('detalles');

                $detallesBiospia = DetalleBiopsia::where('IdSolicitud', $solicitude->IdSolicitud)->first();

                if ($detallesBiospia) {
                    $detallesBiospia->MotivoEstudio = $detalles['MotivoEstudio'] ?? null;
                    $detallesBiospia->DatosClinicos = $detalles['DatosClinicos'] ?? null;
                    $detallesBiospia->DatosMuestra = $detalles['DatosMuestra'] ?? null;
                    $detallesBiospia->save();

                    // Sincronizar diagnósticos
                    if (!empty($detalles['Diagnosticos'])) {
                        $diagnosticosEnviados = collect($detalles['Diagnosticos']);
                        $diagnosticosExistentes = $detallesBiospia->diagnosticos;

                        // Eliminar diagnósticos que ya no están en la lista enviada
                        $diagnosticosExistentes->each(function ($diagnostico) use ($diagnosticosEnviados) {
                            if (!$diagnosticosEnviados->contains('IdDiagnostico', $diagnostico->IdDiagnostico)) {
                                $diagnostico->delete();
                            }
                        });

                        // Actualizar o crear nuevos diagnósticos
                        foreach ($diagnosticosEnviados as $diagnostico) {
                            $detalleDiagnostico = DetalleDiagnostico::updateOrCreate(
                                [
                                    'IdAnatoDetalleBiopsia' => $detallesBiospia->IdAnatoDetalleBiopsia,
                                    'IdDiagnostico' => $diagnostico['IdDiagnostico'],
                                ],
                                [
                                    'Descripcion' => $diagnostico['Descripcion'],
                                    'Codigo' => $diagnostico['Codigo'],
                                    'Tipo' => $diagnostico['Tipo'] ?? null,
                                ]
                            );
                        }
                    } else {
                        // Si no se enviaron diagnósticos, eliminar todos los existentes
                        $detallesBiospia->diagnosticos()->delete();
                    }
                }
            }

            DB::connection('sigh')->commit();

            // Devolver la respuesta con el objeto actualizado
            return response()->json([
                'message' => 'Solicitud actualizada con éxito',
                'data' => new SolicitudesResource($solicitude), // Usar el recurso para transformar el objeto
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al actualizar la solicitud', 'message' => $e->getMessage()], 500);
        }
    }


    public function show(Solicitudes $solicitude)
    {
        return new SolicitudesResource($solicitude);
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

    public function solicitudBiopsia(Solicitudes $solicitude, Request $request)
    {
        $view = view('anatopatologia::reports.solicitudes.biopsia', compact('solicitude'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $solicitude->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function solicitudCitologia(Solicitudes $solicitude, Request $request)
    {
        $view = view('anatopatologia::reports.solicitudes.citologia', compact('solicitude'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $solicitude->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function solicitudCervico(Solicitudes $solicitude, Request $request)
    {
        $view = view('anatopatologia::reports.solicitudes.cervico', compact('solicitude'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $solicitude->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function buscarPorCodigo(Request $request)
    {
        // Obtén el código de barras desde la solicitud
        $codigo = $request->query('codigo');

        \Log::info('Código recibido:', ['codigo' => $codigo]); // Para depuración

        if (empty($codigo)) {
            return response()->json(['error' => 'El código no puede estar vacío'], 400);
        }

        $solicitud = DB::table('sigh.dbo.AnatoSolicitudes')
            ->where('CodigoMuestra', $codigo)
            ->first();

        if ($solicitud) {
            return response()->json($solicitud);
        } else {
            return response()->json(['error' => 'Solicitud no encontrada'], 404);
        }
    }

    public function procesar($id)
    {
        try {
            // Buscar la solicitud por su ID
            $solicitud = Solicitudes::on('sigh')->find($id);

            if (!$solicitud) {
                return response()->json(['message' => 'Solicitud no encontrada'], 404);
            }

            // Validar que la solicitud esté en estado "Solicitado" (0)
            if ($solicitud->Estado != 0) {
                return response()->json(['message' => 'La solicitud no está en estado "Pendiente"'], 400);
            }

            // Cambiar el estado de la solicitud a "En Proceso" (1)
            $solicitud->update(['Estado' => 1]);

            // Verificar si ya existe un informe para esta solicitud
            $informeExistente = $solicitud->informe;

            if ($informeExistente) {
                // Si ya existe un informe, actualizar su estado y limpiar detalles
                $informeExistente->update(['EstadoPro' => 1]);

                // Limpiar detallesInf si ya existe un registro
                if ($informeExistente->detalleCitologiaInf) {
                    $informeExistente->detalleCitologiaInf->diagnosticosInf()->delete(); // Eliminar diagnósticos existentes
                }
            } else {
                // Si no existe un informe, crear uno nuevo
                $informe = Informes::create([
                    'IdSolicitud' => $solicitud->IdSolicitud,
                    'EstadoPro' => '1', // Estado del informe (En Proceso)
                    'FechaRecepcion' => now(), // Fecha actual
                    'IdUsuario' => auth()->id(), // ID del usuario autenticado
                ]);
            }

            return response()->json([
                'message' => 'Solicitud procesada correctamente',
                'solicitud' => new SolicitudesResource($solicitud),
                'informe' => new InformesResource($informeExistente ?? $informe),
            ]);

        } catch (\Exception $e) {
            // Manejar cualquier error inesperado
            return response()->json([
                'message' => 'Error al procesar la solicitud',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
