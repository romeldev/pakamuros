<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\RefColegio;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\RefColegiosRequest;
use Modules\Common\Http\Resources\RefColegioResource;

class RefColegiosController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = RefColegio::query();

        //Mostrar segun filtro de codigo y Descripcion 
        // por Descripcion 
        if ($request->has('Descripcion') && !$request->has('Codigo')) {
            $query->where('Descripcion', 'like', '%' . $request->Descripcion . '%');
        }

        // por codigo
        if ($request->has('Codigo') && !$request->has('Descripcion')) {
            $query->where('Codigo', $request->Codigo);
        }

        $data = $query->orderBy('Codigo')
            ->paginate($request->itemsPerPage ?? 10);

        return RefColegioResource::collection($data);
    }

   
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(RefColegiosRequest $request)
    {
        DB::beginTransaction();
        try {
            $refcolegio = (new RefColegio())->saveData($request);

            DB::commit();
            return new RefColegioResource($refcolegio);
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
    public function show(RefColegio $refcolegio)
    {
        return new RefColegioResource($refcolegio);
    }

    

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(RefColegiosRequest $request, RefColegio $refcolegio)
    {
        DB::beginTransaction();
        try{
            $refcolegio->saveData($request);
            DB::commit();
            return new RefColegioResource($refcolegio);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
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
            $deleted = RefColegio::where('Codigo', $id)->delete();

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
