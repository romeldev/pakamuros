<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CondicionTrabajo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CondicionTrabajoRequest;
use Modules\Common\Http\Resources\CondicionTrabajoResource;

class CondicionTrabajoController extends Controller
{


    public function index(Request $request)
    {
        $data = CondicionTrabajo::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->when($request->Estado == true, function ($query) {
                return $query->where('Estado', true); // Filtra solo activos
            })
            ->orderBy('Descripcion') //kldfjkldfkldf
            ->paginate($request->itemsPerPage?? 10);

        return CondicionTrabajoResource::collection($data);
    }


    public function store(CondicionTrabajoRequest $request)
    {
        DB::beginTransaction();
        try {
            $condiciontrabajo = (new CondicionTrabajo())->saveData($request);
            // return new CondicionTrabajoResource($condiciontrabajo);
            DB::commit();
            return new CondicionTrabajoResource($condiciontrabajo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CondicionTrabajoRequest $request, CondicionTrabajo $condiciontrabajo)
    {
        DB::beginTransaction();
        try{
            $condiciontrabajo->saveData($request);
            DB::commit();
            return new CondicionTrabajoResource($condiciontrabajo);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }


    public function show(CondicionTrabajo $condiciontrabajo)
    {
        return new CondicionTrabajoResource($condiciontrabajo);
    }


    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = CondicionTrabajo::where('IdCondicionTrabajo', $id)->delete();

            if ($deleted) {
                return response()->json(['message' => 'Registro eliminado con éxito.'], 200);
            } else {
                return response()->json(['error' => 'Registro no encontrado o no se pudo eliminar.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



}
