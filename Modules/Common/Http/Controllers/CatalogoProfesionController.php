<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CatalogoProfesionRequest;
use Modules\Common\Http\Resources\CatalogoProfesionResource;
use Modules\Common\Models\CatalogoProfesion;

class CatalogoProfesionController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoProfesion::query()
            ->with(['Colegio'])
            ->when($request->Codigo, function ($query, $value) {
                return $query->where('IdEspecialidad', 'like', "%$value%");
            })
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return CatalogoProfesionResource::collection($data);
    }

    public function store(CatalogoProfesionRequest $request)
    {
        DB::beginTransaction();
        try {
            $catalogoProfesion = (new CatalogoProfesion())->saveData($request);
            // return new CatalogoProfesionResource($catalogoProfesion);
            DB::commit();
            return new CatalogoProfesionResource($catalogoProfesion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CatalogoProfesionRequest $request, CatalogoProfesion $catalogoProfesion)
    {
        DB::beginTransaction();
        try {
            $catalogoProfesion->saveData($request);
            // return new CatalogoProfesionResource($catalogoProfesion);
            DB::commit();
            return new CatalogoProfesionResource($catalogoProfesion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CatalogoProfesion $catalogoProfesion)
    {
        return new CatalogoProfesionResource($catalogoProfesion);
    }

    public function destroy(CatalogoProfesion $catalogoProfesion)
    {
        DB::beginTransaction();
        try {
            $deleted = $catalogoProfesion->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
