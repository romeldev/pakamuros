<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Http\Requests\ExamenPlantillaRequest;
use Modules\Laboratorio\Http\Resources\v1\ExamenPlantillaListResource;
use Modules\Laboratorio\Http\Resources\v1\ExamenPlantillaShowResource;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;

class ExamenPlantillaController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return ExamenPlantillaListResource::collection($records);
    }

    public function store(ExamenPlantillaRequest $request)
    {
        $record = (new ExamenPlantilla())->saveData($request->all());
        return response()->json('Ok');
    }

    public function update(ExamenPlantillaRequest $request, ExamenPlantilla $examen)
    {
        $record = $examen->saveData($request->all());
        return response()->json('Ok');
    }

    public function show(ExamenPlantilla $examen)
    {
        return response()->json(new ExamenPlantillaShowResource($examen));;
    }

    private function getData($request)
    {
        $query = ExamenPlantilla::query()
            ->with(['Area'])
            ->withCount(['PruebasPlantilla'])
            ->when($request->Search, function ($q, $value) {
                $value = trim($value);
                return $q->where(function ($q) use ($value) {
                    $q->where(DB::raw("RTRIM(LTRIM(Descripcion)) COLLATE SQL_Latin1_General_CP1_CI_AI"),  'like', "$value%")
                        ->orWhere('codigo', 'like', "$value%");
                });
            })
            ->orderBy('Descripcion', 'asc');

        isset($request->Descripcion) && $query->WhereDescripcion("%{$request->Descripcion}%");
        isset($request->IdArea) && $query->Where('IdAreaLaboratorio', $request->IdArea);
        $request->EsPlantilla == 'true' && $query->Where('child', false);

        return $query;
    }
}
