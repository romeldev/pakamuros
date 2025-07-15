<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\ServicioTua;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\ServicioTuaRequest;
use Modules\Common\Http\Resources\ServicioTuaResource;

class ServicioTuaController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = ServicioTua::query();

    //     //Mostrar segun filtro Nombre
    //     // por Nombre
    //     if ($request->has('Nombre')) {
    //         $query->where('Nombre', 'like', '%' . $request->Nombre . '%');
    //     }

    //     $data = $query->orderBy('IdServicio')
    //         ->paginate($request->itemsPerPage ?? 10);

    //     return ServicioTuaResource::collection($data);
    // }

    public function index(Request $request)
    {
        $query = ServicioTua::select(
                'ServicioTua.IdServicio',
                'ServicioTua.Nombre',
                'ServicioTua.IdAgrupacionServicio',
                'ServicioTua.Hora',
                'AgrupacionServicio.Nombre as NombreAgrupacion'
            )
            ->join('AgrupacionServicio', 'ServicioTua.IdAgrupacionServicio', '=', 'AgrupacionServicio.IdAgrupacion');

        // Filtro por Nombre
        if ($request->has('Nombre')) {
            $query->where('ServicioTua.Nombre', 'like', '%' . $request->Nombre . '%');
        }else{
            //filtro por idAgrupacionServicio
            if ($request->has('IdAgrupacionServicio')) {
                $query->where('ServicioTua.IdAgrupacionServicio', $request->IdAgrupacionServicio);
            }
        }

        $data = $query->orderBy('ServicioTua.IdServicio')
                    ->paginate($request->itemsPerPage ?? 10);

        return ServicioTuaResource::collection($data);
    }

    /**
     * Store a newly created resource in storage.
     * @param AgrupacionesRequest $request
     * @return Renderable
     */
    public function store(ServicioTuaRequest $request)
    {
        DB::beginTransaction();
        try {
            $serviciostua = (new ServicioTua())->saveData($request);

            DB::commit();
            return new ServicioTuaResource($serviciostua);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(ServicioTua $serviciostua)
    {
        return new ServicioTuaResource($serviciostua);
    }

    

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(ServicioTuaRequest $request, ServicioTua $serviciostua)
    {
        DB::beginTransaction();
        try {
            $serviciostua->saveData($request);
            DB::commit();
            return new ServicioTuaResource($serviciostua);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = ServicioTua::where('IdServicio', $id)->delete();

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
