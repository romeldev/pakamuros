<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use Carbon\Carbon;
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
    // public function index(Request $request)
    // {
    //     // Consultar los registros usando el modelo Precio y seleccionando solo 'Codigo' y 'Nombre'
    //     $records = Precio::select('Codigo', 'Nombre')->paginate();


    //     // Retornar los registros usando el recurso CatBienesInsumosResource
    //     return CatBienesInsumosResource::collection($records);
    // }
    // public function index(Request $request)
    // {
    //     $data = Precio::query()
    //         // No necesitas usar with para atributos que son parte del modelo
    //         ->when($request->Codigo, function ($q, $value) {
    //             $q->where("Codigo", "like", "%{$value}%");
    //         })
    //         ->when($request->Nombre, function ($q, $value) {
    //             $q->where("Nombre", "like", "%{$value}%");
    //         })

    //         ->orderBy('Nombre')
    //         ->paginate($request->itemsPerPage ?? 15);

    //     return CatBienesInsumosResource::collection($data);
    // }
    // public function index(Request $request)
    // {
    //     // Consulta a farmHistPrecio con la relación a Precio
    //     $data = farmHistPrecio::query()
    //     ->with(['catalogo' => function ($query) {
    //         $query->select('Codigo', 'Nombre');
    //     }])
    //     ->whereHas('catalogo')  // Solo obtener los registros donde exista una relación con Precio
    //     ->when($request->Codigo, function ($q, $value) {
    //         $q->whereHas('catalogo', function ($q) use ($value) {
    //             $q->where("Codigo", "like", "%{$value}%");
    //         });
    //     })
    //     ->when($request->Nombre, function ($q, $value) {
    //         $q->whereHas('catalogo', function ($q) use ($value) {
    //             $q->where("Nombre", "like", "%{$value}%");
    //         });
    //     })
    //     ->paginate($request->itemsPerPage ?? 15);

    //     // Retornar los datos formateados con el recurso adecuado
    //     return HisPrecioResource::collection($data);
    // }
    public function index(Request $request)
    {
        $data = farmHistPrecio::query()
            ->with(['catalogo'])
            ->when($request->Codigo, function($q, $value){
                $q->whereHas('catalogo', function($query) use ($value) {
                    $query->where("Codigo", "like", "%{$value}%");
                });
            })
            ->when($request->Nombre, function($q, $value){
                $q->whereHas('catalogo', function($query) use ($value) {
                    $query->where("Nombre", "like", "%{$value}%");
                });
            })
            ->paginate($request->itemsPerPage ?? 10);
    
        return HisPrecioResource::collection($data);
    }
   
    public function store(Request $request)
    {
        DB::beginTransaction();

        // dd($request->idProducto['IdProducto']);
        try {
            // $precio = (new farmHistPrecio())->saveData($request);

            $precio = new farmHistPrecio();
            $precio->idProducto = $request->idProducto['IdProducto'];

            $precio->PrecioCompra = $request->PrecioCompra;
            $precio->PrecioDistribucion = $request->PrecioDistribucion;
            $precio->PrecioVenta = $request->PrecioVenta;
            $precio->PrecioDonacion = $request->PrecioDonacion;
            // $precio->fecha=Carbon::now();
            $precio->fecha =  Carbon::now()->format('d/m/Y H:i:s');
            $precio->IdUsuario = auth()->id();
            $precio->save();
            // dd($programacion->toArray());
            // return new ProgramacionResource($programacion);
            DB::commit();
            // return new HisPrecioResource($precio);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    

    public function destroy(Almacen $almacen)
    {
        $almacen->idEstado = 0;
        $almacen->save();
        auditSIGH($almacen, 'E');
        return response()->json('ok');
    }


}
