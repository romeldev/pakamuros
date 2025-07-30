<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\Agrupacion;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\AgrupacionRequest;
use Modules\Common\Http\Resources\AgrupacionResource;

class AgrupacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = Agrupacion::query();

        //Mostrar segun filtro de abreviatura y Nombre
        // por Nombre
        if ($request->has('Nombre') && !$request->has('Abreviatura')) {
            $query->where('Nombre', 'like', '%' . $request->Nombre . '%');
        }

        // por abreviatura
        if ($request->has('Abreviatura') && !$request->has('Nombre')) {
            $query->where('Abreviatura', 'like', '%' . $request->Abreviatura . '%');
        }

        $data = $query->orderBy('IdAgrupacion')
            ->paginate($request->itemsPerPage ?? 10);

        return AgrupacionResource::collection($data);
    }

    /**
     * Store a newly created resource in storage.
     * @param AgrupacionesRequest $request
     * @return Renderable
     */
    public function store(AgrupacionRequest $request)
    {
        DB::beginTransaction();
        try {
            $agrupacione = (new Agrupacion())->saveData($request);

            DB::commit();
            return new AgrupacionResource($agrupacione);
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
    public function show(Agrupacion $agrupacione)
    {
        return new AgrupacionResource($agrupacione);
    }

    

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(AgrupacionRequest $request, Agrupacion $agrupacione)
    {
        DB::beginTransaction();
        try {
            $agrupacione->saveData($request);
            DB::commit();
            return new AgrupacionResource($agrupacione);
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
            $deleted = Agrupacion::where('IdAgrupacion', $id)->delete();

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
