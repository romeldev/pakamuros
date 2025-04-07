<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Services\TicketGenerator;
use Modules\Farmacia\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\TipoComprobante;
use Modules\Farmacia\Http\Requests\VentaDeleteRequest;
use Modules\Farmacia\Http\Requests\VentaStoreRequest;
use Modules\Farmacia\Http\Resources\Venta\VentaListResource;
use Modules\Farmacia\Http\Resources\Venta\VentaShowResource;
use Modules\Farmacia\Models\FarmPreVenta;
use App\Models\Auditoria;
use App\Exports\CommonExport;
use Carbon\Carbon;

class VentaController extends Controller
{
    public function __construct()
    {
        //lock saldos on store and destroy
        $this->middleware('farm.input.request:venta,api', ['only' => ['store', 'destroy']]);
    }

    public function index(Request $request)
    {
        $query = $this->getData($request);
        return VentaListResource::collection($query->paginate($request->per_page));
    }

    public function export(Request $request, $type)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $data = $this->getData($request)->without(['movimiento'])->get();
        $resources = [];
        // dd($data, $request->all());
        $resources['records'] = VentaListResource::collection($data)->toArray($request);
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'farmMovimientoVentas', 'EXCEL', '');

        return (new CommonExport())->resources($resources, 'farmacia::reports.venta.ventaExcel')->download('Ventas farmacia' . Carbon::now() . '.xlsx');
    }

    public function show(Venta $venta)
    {
        $idAlmacen = $venta->movimiento->idAlmacenOrigen;
        $venta->load([
            "Atencion.Cuenta.Estado",
            "Atencion.DatosAdicionales",
            "FuenteFinanciamiento",
            "TipoFinanciamiento",
            "Preventa",
            "Paciente",
            "Movimiento.Origen",
            "Movimiento.Empleado",
            "Movimiento.Estado",
            "TipoFinanciamiento",
            "Receta.Evolucion",
            "MovDetalles.Bien" => function ($q) use ($idAlmacen) {
                $q->with(['Saldos' => function ($q) use ($idAlmacen) {
                    $q->where('cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
                }]);
            },
        ]);

        return response()->json(new VentaShowResource($venta));
    }

    public function store(VentaStoreRequest $request)
    {
        $tipoVenta = $request->TipoVenta;
        DB::connection('sigh')->beginTransaction();
        try {
            if ($tipoVenta === 'P') {
                $data = FarmPreVenta::storePreVenta($request);
                DB::connection('sigh')->commit();
                $data = \Modules\Farmacia\Http\Resources\Venta\PreventaListResource::make($data);
                return response()->json($data);
            } else {
                $data = Venta::storeVentaDirecta($request);
                DB::connection('sigh')->commit();
                $data = VentaListResource::make($data);
                return response()->json($data);
            }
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
                $mov = Venta::anularVenta($request);
            } else {
                $preventa = FarmPreVenta::anularPreVenta($request);
            }
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

    public function ticket(Venta $venta, $formato = '80')
    {
        $venta->load([
            "atencion",
            "movimiento.origen",
            "paciente",
            "tipoFinanciamiento",
            "detalles.bien",
        ]);
        $tipoComprobante = TipoComprobante::UseInFarm()->first();
        $venta->detalles = $venta->detalles->sortBy('bien.Nombre');
        $html = view('farmacia::reports.venta.ticket', compact('venta', 'tipoComprobante'))->render();
        return MPDFClass::makeTicket($html,  $formato);
        // return TicketGenerator::make($html, 80, 90);

    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = Venta::with([
            "preventa",
            "paciente",
            "movimiento.origen",
            "tipoFinanciamiento"
        ])->OrderBy('movNumero', 'desc');

        isset($request->idCuenta) && $query->where('idCuentaAtencion', $request->idCuenta);
        isset($request->movimiento) && $query->where('movNumero', $request->movimiento);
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
        isset($request->IdEmpleado) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->where('idUsuario', $request->IdEmpleado);
        });
        isset($request->docNumero) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->where('DocumentoNumero', $request->docNumero);
        });

        return $query;
    }
}
