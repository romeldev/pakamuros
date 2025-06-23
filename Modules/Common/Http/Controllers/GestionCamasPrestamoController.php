<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Carbon\Carbon;
use Modules\Common\Models\CondicionTrabajo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\GestionCamaRequest;
// use Modules\Common\Http\Requests\CondicionTrabajoRequest;
// use Modules\Common\Http\Resources\CondicionTrabajoResource;
use Modules\Common\Http\Resources\GestionCamaResource;
use Modules\Common\Models\GestionCama;
use Modules\Enfermeria\Models\CamaMovimiento;
use Modules\Hospitalizacion\Entities\Cama;
use Modules\Hospitalizacion\Entities\CamaMovimiento as EntitiesCamaMovimiento;

class GestionCamasPrestamoController extends Controller
{
    public function index(Request $request)
    {
        $data = GestionCama::query()
            ->where('IdEstadoCama', 1) 
            ->when($request->IdServicioPropietario, function($q, $value){
                $q->where("IdServicioPropietario", $value);
            })
            ->when($request->IdServicioUbicacionActual, function($q, $value){
                $q->where("IdServicioUbicacionActual", $value);
            })
            ->when($request->IdTiposCama, function($q, $value){
                $q->where("IdTiposCama", $value);
            })
            ->orderBy('IdCama', 'desc') //kldfjkldfkldf
            ->paginate($request->itemsPerPage?? 10);

        return GestionCamaResource::collection($data);
    }


    public function store(GestionCamaRequest $request)
    {
        DB::beginTransaction();
        try {
            $gestioncama = (new GestionCama())->saveData($request);
            // return new CondicionTrabajoResource($gestioncama);
            DB::commit();
            return new GestionCamaResource($gestioncama);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $cama = Cama::findOrFail($id);
            $data = $request->all();
            $auditarCama = false;
            
            if(isset($data["IdServicioNuevo"]) && ($cama->IdServicioUbicacionActual != $data["IdServicioNuevo"])) {
                // Formato ISO-8601 compatible con SQL Server
                $horaActualizacion = Carbon::now()->toIso8601String();
                $auditarCama = true;
                
                // Actualización directa con parámetros bindeados
                $camaMovimientoAnterior = $cama->cama_movimientos->first();
                if($camaMovimientoAnterior) {
                    DB::update("
                        UPDATE sigh.dbo.camasMovimientos 
                        SET FechaSalida = CONVERT(DATETIME2, ?) 
                        WHERE idMovimiento = ?
                    ", [$horaActualizacion, $camaMovimientoAnterior->idMovimiento]);
                }
                
                // Nuevo movimiento con formato explícito
                $dataMovimiento = [
                    "idCama" => $cama->IdCama,
                    "idServicio" => $data["IdServicioNuevo"],
                    "FechaIngreso" => DB::raw("CONVERT(DATETIME2, '".Carbon::now()->format('Y-m-d H:i:s.v')."')"),
                    "FechaSalida" => null
                ];
                
                DB::table('sigh.dbo.camasMovimientos')->insert($dataMovimiento);
                
                $data["IdServicioUbicacionActual"] = $data["IdServicioNuevo"];
            }
            $camaBefore = $cama->toArray();
            $cama->update($data);
                if ($auditarCama) {
                    Auditoria::Agregar(
                        auth()->id(),
                        Auditoria::MODIFICAR,
                        $cama->IdCama,
                        $cama->getTable(),
                        deviceName(),
                        $cama->toArray(), // Todos los datos actuales (no solo cambios)
                        $camaBefore // Todos los datos anteriores
                    );
                }
            DB::commit();
            
            return response()->json([
                'success' => true,
                'data' => new GestionCamaResource($cama)
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la cama',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTrace() : null
            ], 500);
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
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

}
