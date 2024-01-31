<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CatalogoEspecialidadRequest;
use Modules\Common\Http\Resources\CatalogoEspecialidadResource;
use Modules\Common\Models\CatalogoEspecialidad;

class CatalogoEspecialidadController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoEspecialidad::query()
            ->with(['Colegio'])
            ->when($request->Codigo, function ($query, $value) {
                return $query->where('IdEspecialidad', 'like', "%$value%");
            })
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return CatalogoEspecialidadResource::collection($data);
    }

    public function store(CatalogoEspecialidadRequest $request)
    {
        DB::beginTransaction();
        try {
            $catalogoEspecialidad = (new CatalogoEspecialidad())->saveData($request);
            // return new CatalogoEspecialidadResource($catalogoEspecialidad);
            DB::commit();
            return new CatalogoEspecialidadResource($catalogoEspecialidad);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CatalogoEspecialidadRequest $request, CatalogoEspecialidad $catalogoEspecialidad)
    {
        DB::beginTransaction();
        try {
            $catalogoEspecialidad->saveData($request);
            // return new CatalogoEspecialidadResource($catalogoEspecialidad);
            DB::commit();
            return new CatalogoEspecialidadResource($catalogoEspecialidad);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CatalogoEspecialidad $catalogoEspecialidad)
    {
        return new CatalogoEspecialidadResource($catalogoEspecialidad);
    }

    public function destroy(CatalogoEspecialidad $catalogoEspecialidad)
    {
        DB::beginTransaction();
        try {
            $deleted = $catalogoEspecialidad->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
