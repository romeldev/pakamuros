<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\DependenciaResource;
use Modules\Farmacia\Models\DependenciaExterna;

class DependenciaController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        return DependenciaResource::collection($query->paginate($request->per_page));
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = DependenciaExterna::with([
            'TipoLocal',
            'TipoSuministro',
        ])
            ->OrderBy('descripcion', 'asc');

        // isset($request->fechaInicio) && $query->whereDate('FechaCreacion', '>=', $request->fechaInicio);
        // isset($request->fechaFin) && $query->whereDate('FechaCreacion', '<=', $request->fechaFin);
        return $query;
    }
}
