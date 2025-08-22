<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Modules\Common\Models\CondicionTrabajo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\GestionCamaRequest;
// use Modules\Common\Http\Requests\CondicionTrabajoRequest;
// use Modules\Common\Http\Resources\CondicionTrabajoResource;
use Modules\Common\Http\Resources\GestionCamaResource;
use Modules\Common\Models\CorteCama;
use Modules\Common\Models\CorteCamaDetalle;
use Modules\Common\Models\GestionCama;
use Modules\Emergencia\Models\EvolucionActual;
use Modules\Hospitalizacion\Entities\Cama;

class GestionCamasController extends Controller
{
    public function index(Request $request)
    {
        $data = GestionCama::query()
            ->when($request->Codigo, function ($query, $value) {
                return $query->where('Codigo', 'like', "%$value%");
            })
            ->when($request->IdEstadoCama, function($q, $value){
                $q->where("IdEstadoCama", $value);
            })
            ->when($request->IdTiposCama, function($q, $value){
                $q->where("IdTiposCama", $value);
            })
            ->when($request->IdServicioPropietario, function($q, $value){
                $q->where("IdServicioPropietario", $value);
            })
            ->when($request->IdServicioUbicacionActual, function($q, $value){
                $q->where("IdServicioUbicacionActual", $value);
            })
            ->when($request->has('EsPrestamo'), function($q) use ($request) {
                if ($request->EsPrestamo == '1') {
                    $q->whereColumn('IdServicioPropietario', '!=', 'IdServicioUbicacionActual');
                } elseif ($request->EsPrestamo == '0') {
                    $q->whereColumn('IdServicioPropietario', '=', 'IdServicioUbicacionActual');
                }
            })
            ->orderBy('IdCama', 'asc') //kldfjkldfkldf
            ->paginate($request->itemsPerPage?? 10);

        return GestionCamaResource::collection($data);
    }


    public function store(GestionCamaRequest $request)
    {
        DB::beginTransaction();
        try {
            $gestioncama = (new GestionCama())->saveData($request);
            // return new CondicionTrabajoResource($gestioncama);
                    // Auditoría: Creación
            Auditoria::Agregar(
                auth()->id(),
                Auditoria::AGREGAR,
                $gestioncama->IdCama, // Asegúrate de que sea el ID correcto
                $gestioncama->getTable(),
                deviceName(),
                $gestioncama->toArray()
            );
            DB::commit();
            return new GestionCamaResource($gestioncama);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(GestionCamaRequest $request, GestionCama $gestioncama)
    {
        DB::beginTransaction();
        try{
            $gestioncama->saveData($request);
            // Auditoría: Actualización
            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::MODIFICAR,             // Acción (Modificar)
                $gestioncama->IdCama,       // ID registro afectado
                $gestioncama->getTable(),        // Tabla (ej: "camas")
                deviceName(),                  // Dispositivo
                $gestioncama->toArray()          // Datos completos
            );       
            DB::commit();
            return new GestionCamaResource($gestioncama);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }


    public function show(Cama $gestioncama)
    {
        return new GestionCamaResource($gestioncama);
    }


    public function destroy(Request $request, GestionCama $gestioncama)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $gestioncama->deleteData($request);
            // Eliminar la solicitud
            $gestioncama->delete();
            $a = Auditoria::Agregar(
                auth()->id(),                   // ID usuario
                Auditoria::ELIMINAR,             // Acción (Modificar)
                $gestioncama->IdCama,       // ID registro afectado
                $gestioncama->getTable(),        // Tabla (ej: "camas")
                deviceName(),                  // Dispositivo
                $gestioncama->toArray()          // Datos completos
            );
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function camasPorServicio(Request $request)
    {
        $query = GestionCama::with([
                'servicioCamasProp:IdServicio,Nombre,IdTipoServicio,IdEspecialidad', 
                'servicioCamasProp.tipoServicio:IdTipoServicio,Descripcion',
                'servicioCamasProp.especialidad:IdEspecialidad,Nombre'
            ])
            ->select('IdServicioPropietario')
            ->selectRaw('COUNT(*) as TotalCamas')
            ->selectRaw('SUM(CASE WHEN IdEstadoCama = 1 THEN 1 ELSE 0 END) as CamasDisponibles')
            ->selectRaw('SUM(CASE WHEN IdEstadoCama = 3 THEN 1 ELSE 0 END) as CamasOcupadas')
            ->groupBy('IdServicioPropietario')
            ->orderBy('IdServicioPropietario', 'asc');
        
        $resultados = $query->get()->map(function($item) {
            return [
                'IdServicioPropietario' => $item->IdServicioPropietario,
                'TotalCamas' => $item->TotalCamas,
                'CamasDisponibles' => $item->CamasDisponibles,
                'CamasOcupadas' => $item->CamasOcupadas,
                'NombreServicio' => $item->servicioCamasProp ? $item->servicioCamasProp->Nombre : 'Servicio no encontrado',
                'TipoServicio' => $item->servicioCamasProp && $item->servicioCamasProp->tipoServicio 
                    ? $item->servicioCamasProp->tipoServicio->Descripcion : 'Tipo no especificado',
                'Especialidad' => $item->servicioCamasProp && $item->servicioCamasProp->especialidad 
                    ? $item->servicioCamasProp->especialidad->Nombre : 'Sin especialidad',
                'IdEspecialidad' => $item->servicioCamasProp && $item->servicioCamasProp->especialidad 
                    ? $item->servicioCamasProp->especialidad->IdEspecialidad : null
            ];
        });
        
        // Agrupar por especialidad
        $agrupado = $resultados->groupBy('IdEspecialidad')->map(function($servicios, $idEspecialidad) {
            $primero = $servicios->first();
            return [
                'IdEspecialidad' => $idEspecialidad,
                'NombreEspecialidad' => $primero['Especialidad'],
                'TotalServicios' => $servicios->count(),
                'TotalCamasEspecialidad' => $servicios->sum('TotalCamas'),
                'Servicios' => $servicios
            ];
        })->values();
        
        return $agrupado;
    }
    public function detalleCamasPorServicio($idServicio)
    {
        try {
            $camas = GestionCama::with([
                'servicioCamas:IdServicio,Nombre',
                'estado_cama:IdEstadoCama,Descripcion',
                'tipocama:IdTipoCama,Descripcion',
                // 'ultimoMovimiento'
            ])
            ->where('IdServicioPropietario', $idServicio)
            ->orderBy('IdEstadoCama')
            ->get()
            ->map(function ($cama) {
                return [
                    'IdCama' => $cama->IdCama,
                    // 'Numero' => $cama->NumeroCama,
                    'ServicioActual' => optional($cama->servicioCamas)->Nombre,
                    'Estado' => optional($cama->estado_cama)->Descripcion ?? 'SIN ESTADO',
                    'TipoCama' => optional($cama->tipocama)->Descripcion,
                    // 'UltimoMovimiento' => optional($cama->ultimoMovimiento)->only([
                    //     'FechaMovimiento', 
                    //     'TipoMovimiento', 
                    //     'Observaciones'
                    // ])
                ];
            });
    
            return response()->json($camas);
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener camas: ' . $e->getMessage()
            ], 500);
        }
    }
    public function movimientos($id)
    {
        $cama = GestionCama::with(['cama_movimientos' => function($query) {
            $query->orderBy('FechaIngreso', 'desc');
        }])->findOrFail($id);

        return response()->json($cama->cama_movimientos);
    }
    
    public function generarCorte(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Obtener el user_id de la request o usar auth()->id() como fallback
            $userId = $request->user_id ?? auth()->id();
            $fecha = now();

            $corte = CorteCama::create([
                'FechaCorte' => $fecha,
                'IdUsuarioCorte' => $userId,
            ]);

            $camas = DB::connection('sigh')->table('camas')->select([
                'IdCama',
                'IdPaciente',
                'IdAtencion', 
                'IdEstadoCama',
                'IdServicioPropietario',
                'IdServicioUbicacionActual',
                'EsAislado',
                'EsVirtual',
                'ConOxigeno',
                'ConVentilador',
                'EquipoMulti',
                'MonitorFetal',
                'BombaInfusion',
            ])->get();

            foreach ($camas as $cama) {
                // Obtener diagnósticos actuales para la cama
                $diagnosticosIds = $this->obtenerIdsDiagnosticos($cama);

                CorteCamaDetalle::create([
                    'IdCorteCama' => $corte->IdCorteCama,
                    'IdCama' => $cama->IdCama,
                    'IdPaciente' => $cama->IdPaciente,
                    'IdEstadoCama' => $cama->IdEstadoCama,
                    'EsAislado' => $cama->EsAislado,
                    'EsVirtual' => $cama->EsVirtual,
                    'ConOxigeno' => $cama->ConOxigeno,
                    'ConVentilador' => $cama->ConVentilador,
                    'EquipoMulti' => $cama->EquipoMulti,
                    'MonitorFetal' => $cama->MonitorFetal,
                    'BombaInfusion' => $cama->BombaInfusion,
                    'IdServicioPropietario' => $cama->IdServicioPropietario,
                    'IdServicioUbicacionActual' => $cama->IdServicioUbicacionActual,
                    'Dx' => $diagnosticosIds,
                ]);
            }

            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Corte creado con exito'], 201);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json(['error' => 'Error al crear el Corte', 'message' => $e->getMessage()], 500);
        }
    }

    public function historialDetallado($idCama)
    {
        $cama = GestionCama::with([
            'servicioCamasProp',
            'servicioCamas',
            'estado_cama',
            'pacienteCamas',
            'cama_movimientos' => function($query) {
                $query->with(['servicio'])
                    ->orderBy('FechaIngreso', 'desc');
            }
        ])->findOrFail($idCama);
    
        // Transformación para el frontend
        $movimientosFormateados = $cama->cama_movimientos->map(function($mov, $index) use ($cama) {
            // Obtener el movimiento anterior (si existe)
            $movimientoAnterior = $cama->cama_movimientos->get($index + 1); // +1 porque están ordenados DESC
            
            // Determinar el servicio anterior
            $servicioAnterior = null;
            if ($movimientoAnterior && $movimientoAnterior->servicio) {
                $servicioAnterior = [
                    'IdServicio' => $movimientoAnterior->servicio->IdServicio,
                    'Nombre' => $movimientoAnterior->servicio->Nombre
                ];
            }

            return [
                'idMovimiento' => $mov->idMovimiento,
                'idServicio' => $mov->idServicio,
                'servicio' => $mov->servicio ? [
                    'IdServicio' => $mov->servicio->IdServicio,
                    'Nombre' => $mov->servicio->Nombre
                ] : null,
                'servicioAnterior' => $servicioAnterior, // Nuevo campo: servicio de donde vino
                'FechaIngreso' => $mov->FechaIngreso,
                'FechaSalida' => $mov->FechaSalida,
            ];
        }); 

        return response()->json([
            'cama' => new GestionCamaResource($cama),
            'movimientos' => $movimientosFormateados,
            'success' => true
        ]);
    }
    protected function obtenerIdsDiagnosticos($cama)
    {
        if (empty($cama->IdAtencion)) {
            return null;
        }

        $evolucionActual = EvolucionActual::where('IdAtencion', $cama->IdAtencion)->first();

        if (!$evolucionActual) {
            return null;
        }

        $diagnosticos = DB::table('SISJAEN.dbo.evolucion_diagnosticos')
            ->where('IdEvolucion', $evolucionActual->IdEvolucion)
            ->pluck('IdDiagnostico');

        // Convertir explícitamente a array
        return $diagnosticos->isNotEmpty() ? $diagnosticos->toArray() : null;
    }

    public function cambiarEstado(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cama = GestionCama::find($request->IdCama);
            
            if (!$cama) {
                return response()->json(['error' => 'Cama no encontrada'], 404);
            }

            // Guardar estado anterior para auditoría
            $estadoAnterior = $cama->toArray();
            
            // Aplicar cambios según la acción
            switch ($request->Accion) {
                case 'aislada':
                    $cama->EsAislado = true;
                    break;

                case 'disponible':
                    $cama->IdEstadoCama = 1;
                    break;

                case 'normal':
                    $cama->EsAislado = false;
                    break;
                    
                case 'inoperativa':
                    $cama->IdEstadoCama = 2;
                    break;
                    
                default:
                    return response()->json(['error' => 'Acción no válida'], 400);
            }

            $cama->save();

            // Registrar auditoría
            Auditoria::Agregar(
                auth()->id(),
                Auditoria::MODIFICAR,
                $cama->IdCama,
                $cama->getTable(),
                deviceName(),
                $estadoAnterior, // Datos anteriores
                $cama->toArray() // Datos nuevos
            );

            DB::connection('sigh')->commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Estado de cama actualizado correctamente',
                'data' => new GestionCamaResource($cama)
            ]);
            
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'error' => 'Error al cambiar el estado de la cama: ' . $e->getMessage()
            ], 500);
        }
    }
}
