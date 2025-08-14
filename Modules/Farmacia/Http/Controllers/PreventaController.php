<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Requests\PreVentaUpdateRequest;
use Modules\Farmacia\Http\Resources\Venta\PreventaListResource;
use Modules\Farmacia\Http\Resources\Venta\PreventaResource;
use Modules\Farmacia\Models\FarmPreVenta;
use App\SIGH\Models\Farmacia\Almacen;
use Modules\Farmacia\Http\Resources\Venta\PreventaProductoControlado;

class PreventaController extends Controller
{
    public function __construct()
    {
        $this->middleware('farm.input.request:venta,api', ['only' => ['update']]);
    }

    public function index(Request $request)
    {
        $query = $this->getData($request);
        return PreventaListResource::collection($query->paginate($request->per_page));
    }

    public function show(FarmPreVenta $preventa)
    {
        //add to request
        request()->merge(['idAlmacen' => $preventa->idAlmacen]);
        // $IdFarmacias = [6, 8, 116, 155, 211];
        $IdFarmacias = Almacen::where('idTipoLocales', 'F')->get()->pluck('idAlmacen')->toArray();
        $preventa->load([
            "almacen",
            "paciente",
            "vendedor",
            "estado",
            "atencion",
            "movimientoVenta",
            "tipoFinanciamiento",
            'RecetaFarm.Evolucion', //add
            "detalles.bien" => function ($q) use ($IdFarmacias) {
                $q->with(['saldos' => function ($query) use ($IdFarmacias) {
                    return $query->where('cantidad', '>=', 0)->whereHas('almacen', function ($query) use ($IdFarmacias) {
                        return $query->where(['idTipoLocales' => 'F'])
                            ->whereIn('idAlmacen', $IdFarmacias);
                    });
                }]);
            },
            // "detalles.bien" => function ($q) use ($idAlmacen) {
            //     $q->with(['saldos' => function ($q) use ($idAlmacen) {
            //         $q->where('cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
            //     }]);
            // },
        ]);

        return response()->json(new PreventaResource($preventa));
    }

    public function update(PreVentaUpdateRequest $request, FarmPreVenta $preventa)
    {
        $preventa->updatePreVenta($request);
        return response()->json(new PreventaResource($preventa));
    }

    public function ticket(FarmPreVenta $preventa)
    {
        $preventa->load([
            "almacen",
            "paciente",
            "vendedor",
            "estado",
            "tipoFinanciamiento",
            "detalles.bien",
        ]);
        $preventa->detalles = $preventa->detalles->sortBy('bien.Nombre');
        $html = view('farmacia::reports.preventa.ticket', compact('preventa'))->render();
        return MPDFClass::makeTicket($html,  70);
    }

    public function destroy(FarmPreVenta $preventa, Request $request)
    {

        DB::connection('sigh')->beginTransaction();
        try {
            $preventa = FarmPreVenta::anularPreVenta($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = FarmPreVenta::with([
            "almacen",
            "paciente",
            "vendedor",
            "estado",
            "tipoFinanciamiento"
        ])
            ->OrderBy('idPreventa', 'desc');

        isset($request->idCuenta) && $query->where('idCuentaAtencion', $request->idCuenta);
        isset($request->fechaInicio) && $query->whereDate('FechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaCreacion', '<=', $request->fechaFin);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->almacenId) && $query->where('idAlmacen', $request->almacenId);
        isset($request->DocIdentidadExt) && $query->where('DocIdentidadExt', $request->DocIdentidadExt);
        isset($request->IdEmpleado) && $query->where('idVendedor', $request->IdEmpleado);
        // isset($request->docNumero) && $query->whereHas('movimiento', function ($q) use ($request) {
        //     $q->where('DocumentoNumero', $request->docNumero);
        // });

        return $query;
    }

    public function searchProductoControlado(Request $request){

        $preventa = FarmPreVenta::where('DocIdentidadExt', $request->DocIdentidadExt)
                    ->whereHas('Detalles', function($q){
                        $q->where('idProducto', request()->IdProducto);
                    })
                    ->first();
        return new PreventaProductoControlado($preventa);

    }
}
