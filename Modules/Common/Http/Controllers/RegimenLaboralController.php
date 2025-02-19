<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\RegimenLaboralRequest;
use Modules\Common\Http\Resources\RegimenLaboralResource;
use Modules\Common\Models\RegimenLaboral;

class RegimenLaboralController extends Controller
{
    public function index(Request $request)
    {
        $data = RegimenLaboral::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->when($request->Estado == true, function ($query) {
                return $query->where('Estado', true); // Filtra solo activos
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return RegimenLaboralResource::collection($data);
    }

    public function store(RegimenLaboralRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $regimenlaboral = (new RegimenLaboral())->saveData($request);
            // return new RegimenLaboralResource($regimenlaboral);
            DB::connection('sigh')->commit();
            return new RegimenLaboralResource($regimenlaboral);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RegimenLaboralRequest $request, RegimenLaboral $regimenlaboral)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $regimenlaboral->saveData($request);
            // return new RegimenLaboralResource($regimenlaboral);
            DB::connection('sigh')->commit();
            return new RegimenLaboralResource($regimenlaboral);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(RegimenLaboral $regimenlaboral)
    {
        return new RegimenLaboralResource($regimenlaboral);
    }

    public function destroy(RegimenLaboral $regimenlaboral)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $regimenlaboral->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
