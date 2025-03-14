<?php

namespace Modules\Farmacia\Http\Controllers;

use Carbon\Carbon;
use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\Precio;
use Modules\Farmacia\Models\Almacen;
use Modules\Farmacia\Models\farmHistPrecio;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\Farmacia\Http\Resources\HisPrecioResource;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use Modules\Farmacia\Http\Resources\DependenciaResource;
use Modules\Farmacia\Http\Resources\CatBienesInsumosResource;

class PrecioController extends Controller
{


    public function index(Request $request)
    {
        $data = farmHistPrecio::query()
            ->with(['catalogo'])

            ->when($request->Codigo, function ($q, $value) {
                $q->whereHas('catalogo', function ($query) use ($value) {
                    $query->where("Codigo", "like", "%{$value}%");
                });
            })

            ->when($request->Nombre, function ($q, $value) {
                $q->whereHas('catalogo', function ($query) use ($value) {
                    $query->where("Nombre", "like", "%{$value}%");
                });
            })

            ->when($request->fechaInicio, function ($q, $value) {
                $q->whereDate('fecha', '>=', $value);
            })
            ->when($request->fechaFin, function ($q, $value) {
                $q->whereDate('fecha', '<=', $value);
            })

            ->orderBy('fecha', 'desc')

            ->paginate($request->itemsPerPage ?? 10);

        return HisPrecioResource::collection($data);
    }

    public function store(Request $request)
    {
        try {
            $precio = new farmHistPrecio();
            $precio->idProducto = $request->idProducto['IdProducto'];
            $precio->PrecioCompra = $request->PrecioCompra;
            $precio->PrecioDistribucion = $request->PrecioDistribucion;
            $precio->PrecioVenta = $request->PrecioVenta;
            $precio->PrecioDonacion = $request->PrecioDonacion;
            $precio->fecha =  Carbon::now()->format('d/m/Y H:i:s');
            $precio->IdUsuario = auth()->id();
            $precio->save();

            $catalogo = CatalogoBienInsumo::where('IdProducto', $precio->idProducto)->first();
            $otenerproductos = farmHistPrecio::where('idProducto', $precio->idProducto)
                ->whereYear('fecha', Carbon::now()->year)
                ->get();
            $sumaPrecioVenta = $otenerproductos->sum('PrecioVenta');
            $numeroDeRegistros = $otenerproductos->count();
            if ($numeroDeRegistros) {
                $promedioPrecioVenta = $sumaPrecioVenta / $numeroDeRegistros;
                $precio->PrecioVenta = $promedioPrecioVenta;
                $precio->save();  // Guardar los cambios
            }
            // **Actualizar la tabla CatalogoBienInsumo con los nuevos precios**
            if ($catalogo) {
                $catalogo->update([
                    'PrecioCompra' => $precio->PrecioCompra,
                    'PrecioDistribucion' => $precio->PrecioDistribucion,
                    'PrecioDonacion' => $precio->PrecioDonacion,
                    'idTipoSalidaBienInsumo' => $request->idTipoSalidaBienInsumo ?? $catalogo->idTipoSalidaBienInsumo
                ]);
            }
            $idTiposFinanciamiento = DB::connection('sqlsrv_sigh')->table("FuentesFinanciamientoTarifas")
                ->distinct()
                ->orderBy('idTipoFinanciamiento')
                ->pluck('idTipoFinanciamiento')
                ->toArray(); // Convertir a array

            foreach ($idTiposFinanciamiento as $idTipo) {
                CatalogoBienInsumoHosp::updateOrCreate(
                    [
                        'IdProducto' => $precio->idProducto,
                        'IdTipoFinanciamiento' => $idTipo
                    ],
                    [
                        'PrecioUnitario' => $precio->PrecioVenta,
                        'Activo' => 1 // Activo por defecto
                    ]
                );
            }
        
            return response()->json(['message' => 'Registro guardado y precios actualizados en CatalogoBienInsumo'], 200);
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
