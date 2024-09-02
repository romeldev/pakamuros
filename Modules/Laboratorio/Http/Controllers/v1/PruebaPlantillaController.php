<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Laboratorio\Http\Requests\PruebaPlantillaStoreRequest;
use Modules\Laboratorio\Http\Requests\PruebaPlantillaUpdateRequest;
use Modules\Laboratorio\Http\Resources\v1\PruebaPlantillaListResource;
use Modules\Laboratorio\Http\Resources\v1\PruebaPlantillaShowResource;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;

class PruebaPlantillaController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate();
        return PruebaPlantillaListResource::collection($records);
    }

    public function store(PruebaPlantillaStoreRequest $request){
        $record = (new PruebaPlantilla())->saveData($request);
        return response()->json('Ok');
    }

    public function update(PruebaPlantillaUpdateRequest $request, PruebaPlantilla $prueba){
        $record = $prueba->saveData($request);
        return response()->json('Ok');
    }

    public function show(PruebaPlantilla $prueba){
        return new PruebaPlantillaShowResource($prueba);
    }

    private function getData($request)
    {
        $query = PruebaPlantilla::query()
            ->with(['ExamenesPlantillas' => function ($query) {
                $query->where('Estado', 'Activo');
            }])
            ->withCount(['ExamenesPlantillas' => function ($query) {
                $query->where('Estado', 'Activo');
            }])
            ->orderBy('Descripcion', 'asc');

        isset($request->Descripcion) && $query->whereRaw("Descripcion COLLATE Latin1_General_CI_AI LIKE ?", ["%{$request->Descripcion}%"]);

        // dd($query->toSql());

        return $query;
    }
}
