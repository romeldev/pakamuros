<?php

namespace Modules\Facturacion\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Facturacion\Http\Requests\OrdenServicioRequest;
use Modules\Facturacion\Http\Resources\OrdenServicioBuscarCuentaResource;
use Modules\Facturacion\Http\Resources\OrdenServicioBuscarProductoResoure;
use Modules\Facturacion\Http\Resources\OrdenServicioResource;
use Modules\Facturacion\Http\Resources\OrdenServicioShowResource;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Facturacion\Models\OrdenServicio;

class OrdenServicioController extends Controller
{
    public function index(Request $request)
    {
        $data = OrdenServicio::query()
        ->with(['Paciente', 'EstadoFacturacion'])

        ->when($request->IdOrden, function($q) use($request) {
            return $q->where('IdOrden', $request->IdOrden);
        })
        ->when($request->IdCuenta, function($q) use($request) {
            return $q->where('IdCuentaAtencion', $request->IdCuenta);
        })
        ->when($request->FechaInicio, function($q) use($request) {
            return $q->whereDate('FechaCreacion', '>=', $request->FechaInicio);
        })
        ->when($request->FechaFin, function($q) use($request) {
            return $q->whereDate('FechaCreacion', '<=', $request->FechaFin);
        })
        ->when($request->NroHistoria, function($q) use($request) {
            return $q->whereHas('Paciente', function($q) use($request) {
                return $q->where('NroHistoriaClinica', $request->NroHistoria);
            });
        })
        ->orderBy('FechaCreacion', 'desc')
        ->paginate($request->itemsPerPage?? 10);


        return OrdenServicioResource::collection($data);
    }


    public function show(OrdenServicio $ordenServicio)
    {
        $ordenServicio->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
        ]);

        return new OrdenServicioShowResource($ordenServicio);
    }


    public function store(OrdenServicioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $ordenServicio = (new OrdenServicio())->saveData($request);
            return new OrdenServicioResource($ordenServicio);
            DB::connection('sigh')->commit();
            return new OrdenServicioResource($ordenServicio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(Request $request, OrdenServicio $ordenServicio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $ordenServicio = $ordenServicio->updateData($request);
            return new OrdenServicioResource($ordenServicio);
            DB::connection('sigh')->commit();
            return new OrdenServicioResource($ordenServicio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(OrdenServicioDeleteRequest $request, OrdenServicio $ordenServicio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $ordenServicio->deleteData();
            return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarCuenta(Request $request)
    {
        $atencion = null;
        if(IsNumeric($request->IdCuenta)) {
            $atencion = Atencion::firstWhere('IdCuentaAtencion', $request->IdCuenta);
        }

        if($atencion) {
            $atencion = new OrdenServicioBuscarCuentaResource($atencion);
        }

        return response()->json(['data' => $atencion]);
    }


    public function buscarProductos(Request $request)
    {
        $IdPuntoCarga = $request->IdPuntoCarga;
        $IdTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $IdFiltroTipo = $request->IdFiltroTipo;
        $Filtro = $request->Filtro;
        $TipoServicioOfrecido = $request->TipoServicioOfrecido; // 0: Solo insumos, 1: Solo CPT, 2: Ambos

        $data = CatalogoServicio::query()
        ->when($TipoServicioOfrecido !=2, function($q) use($TipoServicioOfrecido) {
            return $q->where('EsCPT', $TipoServicioOfrecido);
        })
        ->where('idEstado', 1)
        ->where('Nombre', 'like', "%$Filtro%")
        ->whereHas('Precios', function($q) use($IdTipoFinanciamiento){
            return $q->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
        })
        ->whereHas('Puntos', function($q) use($IdPuntoCarga){
            return $q->where('idPuntoCarga', $IdPuntoCarga);
        })
        ->with([
            'Precios' => function($q) use($IdTipoFinanciamiento){
                return $q->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
            },
            'Puntos' => function($q) use($IdPuntoCarga){
                return $q->where('idPuntoCarga', $IdPuntoCarga);
            },
        ])
        ->orderBy('Nombre')
        // ->get();
        ->paginate($request->itemsPerPage?? 10);


        return OrdenServicioBuscarProductoResoure::collection($data);
    }
}
