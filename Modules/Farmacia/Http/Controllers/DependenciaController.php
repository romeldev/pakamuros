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

        // dd($request->all());
        isset($request->descripcion) && $query->where('descripcion', 'like', '%' . $request->descripcion . '%');
        isset($request->codigoSISMED) && $query->where('codigoSISMED', 'like', '%' . $request->codigoSISMED . '%');
        return $query;
    }
}
