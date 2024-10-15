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
    //     $data = farmHistPrecio::query()
    //         ->with(['catalogo'])
    //         ->when($request->Codigo, function($q, $value){
    //             $q->whereHas('catalogo', function($query) use ($value) {
    //                 $query->where("Codigo", "like", "%{$value}%");
    //             });
    //         })
    //         ->when($request->Nombre, function($q, $value){
    //             $q->whereHas('catalogo', function($query) use ($value) {
    //                 $query->where("Nombre", "like", "%{$value}%");
    //             });
    //         })
    //         ->paginate($request->itemsPerPage ?? 10);
    
    //     return HisPrecioResource::collection($data);
    // }
    public function index(Request $request)
    {
        $data = farmHistPrecio::query()
            ->with(['catalogo'])
            
            ->when($request->Codigo, function($q, $value) {
                $q->whereHas('catalogo', function($query) use ($value) {
                    $query->where("Codigo", "like", "%{$value}%");
                });
            })
    
            ->when($request->Nombre, function($q, $value) {
                $q->whereHas('catalogo', function($query) use ($value) {
                    $query->where("Nombre", "like", "%{$value}%");
                });
            })
            
            ->when($request->fechaInicio, function($q, $value) {
                $q->whereDate('fecha', '>=', $value);
            })
            ->when($request->fechaFin, function($q, $value) {
                $q->whereDate('fecha', '<=', $value);
            })
            
            // ->when($request->fechaInicio && $request->fechaFin, function($q) use ($request) {
            //     // Convertir las fechas al formato correcto 'Y-m-d'
            //     $fechaInicio = \Carbon\Carbon::parse($request->fechaInicio)->format('d/m/Y ');
            //     $fechaFin = \Carbon\Carbon::parse($request->fechaFin)->format('d/m/Y ');
    
            //     if ($fechaInicio === $fechaFin) {
            //         $q->whereDate('fecha', $fechaInicio);
            //     } else {
            //         $q->whereBetween('fecha', [$fechaInicio, $fechaFin]);
            //     }
            // })
            ->orderBy('fecha', 'desc')
    
            ->paginate($request->itemsPerPage ?? 10);
    
        return HisPrecioResource::collection($data);
    }
    
    public function store(Request $request)
    {
       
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
 
 
             // Obtener los productos del año actual
             $otenerproductos = farmHistPrecio::where('idProducto', $precio->idProducto)
             ->whereYear('fecha', Carbon::now()->year)
             ->get();
 
            // Calcular la suma de PrecioVenta y el número de registros obtenidos
            $sumaPrecioVenta = $otenerproductos->sum('PrecioVenta');
            $numeroDeRegistros = $otenerproductos->count();

            if ($numeroDeRegistros) {
                $promedioPrecioVenta = $sumaPrecioVenta / $numeroDeRegistros;
                // $ultimoRegistro = $otenerproductos->last();
                // $ultimoRegistro->PrecioVenta = $promedioPrecioVenta;
                // $ultimoRegistro->save();
                $precio->PrecioVenta = $promedioPrecioVenta;
                $precio->save();  // Guardar los cambios
                       
            }

        
          
        } catch (\Exception $e) {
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
