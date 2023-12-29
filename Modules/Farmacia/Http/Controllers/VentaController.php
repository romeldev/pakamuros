<?php

namespace Modules\Farmacia\Http\Controllers;

use Modules\Farmacia\Models\FarmMovimientoVenta;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Farmacia\Http\Requests\VentaDeleteRequest;
use Modules\Farmacia\Http\Requests\VentaStoreRequest;
use Modules\Farmacia\Http\Resources\VentaListResource;
use Modules\Farmacia\Http\Resources\VentaResource;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\FarmPreVenta;
use Modules\Farmacia\Models\SaldoDetallado;

class VentaController extends Controller
{
    public function __construct()
    {
        $this->middleware('farm.input.request:venta,api', ['only' => ['store']]);
    }

    public function index(Request $request)
    {
        $query = $this->getData($request);
        return VentaListResource::collection($query->paginate($request->per_page));
    }

    public function show($ids)
    {
        if (!is_array($ids)) {
            $ids = explode('-', $ids);
        }
        $movimiento = FarmMovimientoVenta::find($ids);
        $idAlmacen = $movimiento->movimiento->idAlmacenOrigen;
        $movimiento->load([
            "atencion",
            "movimiento.origen",
            "preventa",
            "paciente",
            "tipoFinanciamiento",
            "detalles.bien" => function ($q) use ($idAlmacen) {
                $q->with(['saldos' => function ($q) use ($idAlmacen) {
                    $q->where('cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
                }]);
            },
        ]);

        return response()->json(new VentaResource($movimiento));
    }

    public function store(VentaStoreRequest $request)
    {
        $tipoVenta = $request->TipoVenta;
        DB::connection('sigh')->beginTransaction();
        try {
            switch ($tipoVenta) {
                case 'P':
                    $preventa = FarmPreVenta::storePreVenta($request);
                    break;
                case 'D':
                    $mov = FarmMovimiento::storeVentaDirecta($request);
                    break;

                default:
                    throw new \Exception("Tipo de venta no soportado", 1);
                    break;
            }
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 201);
    }

    public function destroy($id, VentaDeleteRequest $request)
    {

        $tipoVenta = $request->TipoVenta;
        DB::connection('sigh')->beginTransaction();
        try {
            if ($request->Despachado) {
                $mov = FarmMovimiento::anularNotaSalida($request);
            } else {
                throw new \Exception("No implementado", 1);
                $preventa = FarmPreVenta::anularPreVenta($request);
            }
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
        $query = FarmMovimientoVenta::with([
            "preventa",
            "paciente",
            "movimiento.origen",
            "tipoFinanciamiento"
        ])->OrderBy('movNumero', 'desc');

        isset($request->idCuenta) && $query->where('idCuentaAtencion', $request->idCuenta);
        isset($request->idFuenteFinanciamiento) && $query->where('idFuenteFinanciamiento', $request->idFuenteFinanciamiento);
        isset($request->fechaInicio) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        });
        isset($request->fechaFin) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->whereDate('fechaCreacion', '<=', $request->fechaFin);
        });
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->almacenId) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->where('idAlmacenOrigen', $request->almacenId)->orWhere('idAlmacenDestino', $request->almacenId);
        });
        isset($request->docNumero) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->where('DocumentoNumero', $request->docNumero);
        });

        return $query;
    }
}
