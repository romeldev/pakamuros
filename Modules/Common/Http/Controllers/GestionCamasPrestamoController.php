<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CondicionTrabajo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\GestionCamaRequest;
// use Modules\Common\Http\Requests\CondicionTrabajoRequest;
// use Modules\Common\Http\Resources\CondicionTrabajoResource;
use Modules\Common\Http\Resources\GestionCamaResource;
use Modules\Common\Models\GestionCama;
use Modules\Hospitalizacion\Entities\Cama;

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
            $cama = Cama::findOrFail($id);
            $updatedCama = Cama::modificar($request->all(), $id);
            
            return response()->json([
                'success' => true,
                'data' => new GestionCamaResource($updatedCama)
            ]);
            
        } catch (\Exception $e) {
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
