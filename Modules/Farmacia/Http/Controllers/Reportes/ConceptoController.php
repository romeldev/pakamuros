<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\RelModConceptoResource;
use Modules\Farmacia\Models\RelMod;

class ConceptoController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request->all());
        $records = $query->paginate($request->per_page ?? 10);
        return RelModConceptoResource::collection($records);
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $query = RelMod::with('concepto');

        return $query;
    }
}
