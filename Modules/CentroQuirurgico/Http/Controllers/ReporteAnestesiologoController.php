<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\ReporteAnestesiologoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteAnestesiologoResource;
use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;

class ReporteAnestesiologoController extends Controller
{
    public function index(Request $request)
    {
        $data = ReporteAnestesiologo::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return ReporteAnestesiologoResource::collection($data);
    }

    public function store(ReporteAnestesiologoRequest $request)
    {
        DB::beginTransaction();
        try {
            $reporteAnestesiologo = (new ReporteAnestesiologo())->saveData($request);
            return new ReporteAnestesiologoResource($reporteAnestesiologo);
            DB::commit();
            return new ReporteAnestesiologoResource($reporteAnestesiologo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteAnestesiologoRequest $request, ReporteAnestesiologo $reporteAnestesiologo)
    {
        DB::beginTransaction();
        try {
            $reporteAnestesiologo->saveData($request);
            // return new ReporteAnestesiologoResource($reporteAnestesiologo);
            DB::commit();
            return new ReporteAnestesiologoResource($reporteAnestesiologo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteAnestesiologo $reporteAnestesiologo)
    {
        return new ReporteAnestesiologoResource($reporteAnestesiologo);
    }

    public function destroy(ReporteAnestesiologo $reporteAnestesiologo)
    {
        DB::beginTransaction();
        try {
            $deleted = $reporteAnestesiologo->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
