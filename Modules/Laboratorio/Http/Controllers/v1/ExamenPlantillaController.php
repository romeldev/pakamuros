<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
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

    public function store(Request $request)
    {
        $record = (new ExamenPlantilla())->saveData($request);
        return response()->json('Ok');
    }

    public function update(Request $request, ExamenPlantilla $examen)
    {
        $record = $examen->saveData($request);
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
            ->orderBy('Descripcion', 'asc');

        isset($request->Descripcion) && $query->WhereDescripcion("%{$request->Descripcion}%");

        return $query;
    }
}
