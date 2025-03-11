<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Requests\InformesRequest;
use Modules\AnatoPatologia\Http\Requests\SubprocesosRequest;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Http\Resources\SubprocesosResource;
use Modules\AnatoPatologia\Models\Informes;
use Modules\AnatoPatologia\Models\InformesMacro;
use Modules\AnatoPatologia\Models\Subprocesos;

class SubprocesosController extends Controller
{
    public function index(Request $request)
    {
        $data = Informes::with([
                'solicitudes.solicitudAnato', // Cargar Solicitud y TipoSolicitud
                'informeMacro', // Cargar informeMacro si existe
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

    public function update(SubprocesosRequest $request, Informes $subproceso)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Actualizar el estado del informe
            $subproceso->EstadoPro = $request->EstadoPro;
            $subproceso->save();
            $subproceso->IdTipoSolicitud = $request->input('IdTipoSolicitud');
            
    
            // Si el informe es de tipo 1, 2, 3, 4, 5 o 6, actualizar los detallesSub
            if (in_array($subproceso->IdTipoSolicitud, [1, 2, 3, 4, 5, 6])) {
                $detallesSub = $request->input('detallesSub', []); // Usar un array vacío como valor predeterminado
    
                // Buscar el registro de detallesSub existente
                $detallesSubproceso = Subprocesos::where('IdInforme', $subproceso->IdInforme)->first();
    
                // Si no existe, crear un nuevo registro
                if (!$detallesSubproceso) {
                    $detallesSubproceso = new Subprocesos();
                    $detallesSubproceso->IdInforme = $subproceso->IdInforme;
                }
    
                // Actualizar los campos de detallesSub
                $detallesSubproceso->Corte = $detallesSub['Corte'] ?? null;
                $detallesSubproceso->Coloracion = $detallesSub['Coloracion'] ?? null;
                $detallesSubproceso->Lamina = $detallesSub['Lamina'] ?? null;
                $detallesSubproceso->Prelectura = $detallesSub['Prelectura'] ?? null;
    
                // Asignar fechas y usuarios solo para los campos que se están guardando
                if (isset($detallesSub['Corte'])) {
                    $detallesSubproceso->FechaCorte = now()->format('Y-m-d H:i');
                    $detallesSubproceso->UsuarioCorte = auth()->id();
                }
                if (isset($detallesSub['Coloracion'])) {
                    $detallesSubproceso->FechaColoracion = now()->format('Y-m-d H:i');
                    $detallesSubproceso->UsuarioColoracion = auth()->id();
                }
                if (isset($detallesSub['Lamina'])) {
                    $detallesSubproceso->FechaLamina = now()->format('Y-m-d H:i');
                    $detallesSubproceso->UsuarioLamina = auth()->id();
                }
                if (isset($detallesSub['Prelectura'])) {
                    $detallesSubproceso->FechaPrelectura = now()->format('Y-m-d H:i');
                    $detallesSubproceso->UsuarioPrelectura = auth()->id();
                }
    
                // Guardar los cambios
                $detallesSubproceso->save();
            }
    
            DB::connection('sigh')->commit();
    
            // Cargar la relación subprocesos para la respuesta
            $subproceso->load('subprocesos');
    
            // Devolver la respuesta con el objeto actualizado
            return response()->json([
                'message' => 'Informe y Subproceso actualizado con éxito',
                'data' => new InformesResource($subproceso),
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
    
            // Depuración del error
            return response()->json([
                'message' => 'Error al actualizar el informe y el subproceso',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }


    public function show(Informes $subproceso)
    {
        return new InformesResource($subproceso);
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
