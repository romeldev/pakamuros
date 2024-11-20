<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\DependenciaResource;
use Modules\Farmacia\Models\Almacen;

class FarmaciaController extends Controller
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
        $almacen = new Almacen();
        $almacen->saveData($request);
        return DependenciaResource::make($almacen);
    }

    public function update(Request $request,Almacen  $almacen)
    {
        $id = $request->IdAlmacen;
        $request->validate([
            'Descripcion' => 'required|max:50|unique:sigh.dbo.farmAlmacen,descripcion,' . $id . ',idAlmacen',
            'CodigoSISMED' => 'nullable|unique:sigh.dbo.farmAlmacen,codigoSISMED,' . $id . ',idAlmacen',
            'IdEstado' => 'required|boolean',
        ]);
        $almacen->saveData($request);
        return DependenciaResource::make($almacen);
    }

    public function destroy(Almacen $almacen)
    {
        $almacen->idEstado = 0;
        $almacen->save();
        auditSIGH($almacen, 'E');
        return response()->json('ok');
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = Almacen::with([
            'TipoLocal',
            'TipoSuministro',
        ])
        ->where('idTipoLocales', '!=', 'X')
            ->OrderBy('descripcion', 'asc');

        isset($request->descripcion) && $query->where('descripcion', 'like', '%' . $request->descripcion . '%');
        isset($request->codigoSISMED) && $query->where('codigoSISMED', 'like', '%' . $request->codigoSISMED . '%');
        isset($request->idEstado) && $query->where('idEstado',  $request->idEstado);
        isset($request->esFarmacia) && $query->where('esFarmacia',  $request->esFarmacia);
        return $query;
    }
}
