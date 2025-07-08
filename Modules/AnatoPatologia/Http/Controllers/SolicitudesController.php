<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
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

use Picqer\Barcode\BarcodeGeneratorPNG;
class SolicitudesController extends Controller
{
    public function index(Request $request)
    {
        $query = Solicitudes::query();

        if ($request->IdSolicitud) {
            $query->where('IdSolicitud', $request->IdSolicitud);
        } else {
            if ($request->has('IdEvolucion') && $request->IdEvolucion !== null) {
                $query->where('IdAtencion', $request->IdAtencion)
                    ->where(function ($q) use ($request) {
                        $q->where('IdEvolucion', $request->IdEvolucion)
                            ->orWhereNull('IdEvolucion');
                    });
            } else if ($request->IdOrdenProcedimiento) {
                $query->where('IdOrdenProcedimiento', $request->IdOrdenProcedimiento);
            }
            else {
                $query->where('IdAtencion', $request->IdAtencion);
            }
        }

        $query->orderBy('Estado', 'asc');

        $data = $query->paginate($request->itemsPerPage ?? 10);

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
            $solicitud->Correlativo = $request->Correlativo;
            $solicitud->IdTipoSolicitud = $request->IdTipoSolicitud;
            $solicitud->IdBiopsiaPieza = $request->IdBiopsiaPieza;
            $solicitud->IdProcedimiento = $request->IdProcedimiento;
            $solicitud->IdDiagnostico = $request->IdDiagnostico;
            $solicitud->IdEvolucion = $request->IdEvolucion;
            $solicitud->IdOrdenProcedimiento = $request->IdOrdenProcedimiento;
            $solicitud->Cantidad = $request->Cantidad;
            $solicitud->Estado = $request->Estado;
            $solicitud->FechaRegistro = now()->format('Y-m-d H:i');
            $idServicio = $request->IdServicioIngreso;
            if ($idServicio == 1) {
                $solicitud->IdUsuario = $request->IdUsuario;
            } else {
                $solicitud->IdUsuario = auth()->id();
            }
            $solicitud->save();

            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::AGREGAR,             // Acción (AGREGAR)
                $solicitud->IdSolicitud,       // ID registro afectado
                $solicitud->getTable(),        // Tabla (ej: "solicitudes")
                deviceName(),                  // Dispositivo
                $solicitud->toArray()          // Datos completos
            );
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
                $detalleCitologia->DatosMuestraCito = $detalles['DatosMuestraCito'] ?? null;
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
            }
            //actualizar a esa atencion el campo GeneraSolicitudAP }
            // evaluar si es servicio diferente a EsAnatomiaPatologica
            Atencion::where('IdAtencion', $request->IdAtencion)
                ->update(['GeneraSolicitudAP' => 1]); // Asumo que 1 significa "Sí" o "Generado"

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
            $solicitude->Correlativo = $request->Correlativo;
            $solicitude->IdProcedimiento = $request->IdProcedimiento;
            $solicitude->IdBiopsiaPieza = $request->IdBiopsiaPieza;
            $solicitude->IdDiagnostico = $request->IdDiagnostico;
            $solicitude->Cantidad = $request->Cantidad;
            $solicitude->IdEvolucion = $request->IdEvolucion;
            $solicitude->Estado = $request->Estado;
            $solicitude->save();

            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::MODIFICAR,             // Acción (Modificar)
                $solicitude->IdSolicitud,       // ID registro afectado
                $solicitude->getTable(),        // Tabla (ej: "solicitudes")
                deviceName(),                  // Dispositivo
                $solicitude->toArray()          // Datos completos
            );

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
                    $detalleCitologia->DatosMuestraCito = $detalles['DatosMuestraCito'] ?? null;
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
            // Guardamos el IdAtencion antes de eliminar
            $idAtencion = $solicitude->IdAtencion;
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
                    // $detallesBiospia->diagnosticos()->delete(); // Eliminar diagnósticos relacionados
                    $detallesBiospia->delete(); // Eliminar el detalle de biopsia
                }
            }

            // Eliminar la solicitud
            $solicitude->delete();
            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::ELIMINAR,             // Acción (Modificar)
                $solicitude->IdSolicitud,       // ID registro afectado
                $solicitude->getTable(),        // Tabla (ej: "solicitudes")
                deviceName(),                  // Dispositivo
                $solicitude->toArray()          // Datos completos
            );
            //si esa atencion tiene 0 solicitudes, GeneraSolicitudAP cambiar a false
            $solicitudesRestantes = Solicitudes::where('IdAtencion', $idAtencion)->count();
        
            // Si no hay más solicitudes, actualizar GeneraSolicitudAP a 0
            if ($solicitudesRestantes == 0) {
                Atencion::where('IdAtencion', $idAtencion)
                    ->update(['GeneraSolicitudAP' => 0]);
            }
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
    public function solicitud(Solicitudes $solicitude, Request $request)
    {
            // Generar el código de barras como imagen base64
        $generator = new BarcodeGeneratorPNG();
        $barcodeImage = base64_encode($generator->getBarcode(
            $solicitude->CodigoMuestra,
            $generator::TYPE_CODE_128,
            2,  // Ancho de barras
            60,  // Altura
            [0, 0, 0], // Color negro (RGB)
        ));
        $view = view('anatopatologia::reports.solicitudes.solicitud', [
            'solicitude' => $solicitude,
            'barcodeImage' => $barcodeImage,
        ])->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $solicitude->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
            // Añade JavaScript para generar el código de barras
    //     $script = "
    //     <script src='https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js'></script>
    //     <script>
    //         document.addEventListener('DOMContentLoaded', function() {
    //             JsBarcode('#barcode', '".$solicitude->CodigoMuestra."', {
    //                 format: 'CODE128',
    //                 displayValue: false,
    //                 width: 2,
    //                 height: 60
    //             });
    //         });
    //     </script>
    // ";
    $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function buscarPorCodigo(Request $request)
    {
        $codigo = $request->query('codigo');
        $correlativo = $request->query('correlativo');

        \Log::info('Parámetros recibidos:', [
            'codigo' => $codigo,
            'correlativo' => $correlativo
        ]);

        if (empty($codigo) && empty($correlativo)) {
            return response()->json(['error' => 'Debe proporcionar un código o correlativo'], 400);
        }

        $query = DB::table('sigh.dbo.AnatoSolicitudes');

        if ($codigo) {
            $query->where('CodigoMuestra', $codigo);
        } elseif ($correlativo) {
            $query->where('Correlativo', $correlativo);
        }

        $solicitud = $query->first();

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
