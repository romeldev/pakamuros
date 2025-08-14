<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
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

    public function store(PruebaPlantillaStoreRequest $request)
    {
        $record = (new PruebaPlantilla())->saveData($request);
        return response()->json('Ok');
    }

    public function update(PruebaPlantillaUpdateRequest $request, PruebaPlantilla $prueba)
    {
        $record = $prueba->saveData($request);
        return response()->json('Ok');
    }

    public function show(PruebaPlantilla $prueba)
    {
        return new PruebaPlantillaShowResource($prueba);
    }

    private function getData($request)
    {
        $examenFn = function ($query) {
            $query->where('SISJAEN.dbo.ExamenPlantillas.Estado', 'Activo');
        };
        $query = PruebaPlantilla::query()
            ->with(['ExamenesPlantillas' => $examenFn])
            ->withCount(['ExamenesPlantillas' => $examenFn])
            ->when($request->Search, function ($q, $value) {
                $value = trim($value);
                return $q->where(function ($q) use ($value) {
                    $q->where(DB::raw("RTRIM(LTRIM(Descripcion)) COLLATE SQL_Latin1_General_CP1_CI_AI"),  'like', "$value%")
                        ->orWhere('CodigoInterno', 'like', "$value%");
                });
            })
            ->orderBy('Descripcion', 'asc');

        isset($request->Descripcion) && $query->WhereDescripcion("%{$request->Descripcion}%");
        isset($request->IdExamenPlantilla) && $query->WhereHas('ExamenesPlantillas', function ($q) use ($request) {
            $q->where('ExamenPlantillas.IdExamenPlantilla', $request->IdExamenPlantilla);
        });

        return $query;
    }
}
