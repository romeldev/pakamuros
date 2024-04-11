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

    public function store(Request $request)
    {
        $request->validate([
            'Descripcion' => 'required|max:50|unique:sigh.dbo.farmAlmacen,descripcion',
            'CodigoSISMED' => 'nullable|unique:sigh.dbo.farmAlmacen,codigoSISMED',
            'IdEstado' => 'required|boolean',
        ]);
        $dependencia = new DependenciaExterna();
        $dependencia->saveData($request);
        return DependenciaResource::make($dependencia);
    }

    public function update(Request $request,DependenciaExterna  $dependencia)
    {
        $id = $request->IdAlmacen;
        $request->validate([
            'Descripcion' => 'required|max:50|unique:sigh.dbo.farmAlmacen,descripcion,' . $id . ',idAlmacen',
            'CodigoSISMED' => 'nullable|unique:sigh.dbo.farmAlmacen,codigoSISMED,' . $id . ',idAlmacen',
            'IdEstado' => 'required|boolean',
        ]);
        $dependencia->saveData($request);
        return DependenciaResource::make($dependencia);
    }

    public function destroy(DependenciaExterna $dependencia)
    {
        $dependencia->idEstado = 0;
        $dependencia->save();
        auditSIGH($dependencia, 'E');
        return response()->json('ok');
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = DependenciaExterna::with([
            'TipoLocal',
            'TipoSuministro',
        ])
            ->OrderBy('descripcion', 'asc');

        isset($request->descripcion) && $query->where('descripcion', 'like', '%' . $request->descripcion . '%');
        isset($request->codigoSISMED) && $query->where('codigoSISMED', 'like', '%' . $request->codigoSISMED . '%');
        return $query;
    }
}
