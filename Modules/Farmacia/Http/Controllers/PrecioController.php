<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Models\Precio;
use Modules\Farmacia\Models\Almacen;
use Modules\Farmacia\Http\Resources\DependenciaResource;
use Modules\Farmacia\Http\Resources\CatBienesInsumosResource;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\HisPrecioResource;
use Modules\Farmacia\Models\farmHistPrecio;

class PrecioController extends Controller
{
    public function index(Request $request)
    {
        // Consultar los registros usando el modelo Precio y seleccionando solo 'Codigo' y 'Nombre'
        $records = Precio::select('Codigo', 'Nombre')->paginate();

        // Retornar los registros usando el recurso CatBienesInsumosResource
        return CatBienesInsumosResource::collection($records);
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'Descripcion' => 'required|max:50|unique:sigh.dbo.farmAlmacen,descripcion',
    //         'CodigoSISMED' => 'nullable|unique:sigh.dbo.farmAlmacen,codigoSISMED',
    //         'IdEstado' => 'required|boolean',
    //     ]);
    //     $almacen = new Almacen();
    //     $almacen->saveData($request);
    //     return DependenciaResource::make($almacen);
    // }
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $precio = (new farmHistPrecio())->saveData($request);
            // dd($programacion->toArray());
            // return new ProgramacionResource($programacion);
            DB::commit();
            return new HisPrecioResource($precio);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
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
        return $query;
    }
}
