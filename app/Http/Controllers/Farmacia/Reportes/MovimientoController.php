<?php

namespace App\Http\Controllers\Farmacia\Reportes;

use App\Exports\CommonExport;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Http\Resources\Farm\MovResource;
use App\Models\Facturacion\FarmMovimientoDetalle;
use App\Models\Farmacia\FarmAlmacen;
use App\Models\Servicio;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return MovResource::collection($records->paginate($request->per_page));
    }
    public function filters(Request $request)
    {
        $meta['farmacias'] = FarmAlmacen::DisplaySelect();
        $meta['empleados'] = User::Orderby('ApellidoPaterno')->Orderby('ApellidoMaterno')->CanBarItem('MovimientoHistoria')
            ->DisplaySelect();
        $meta['serviciosDestino'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        return response()->json($meta);
    }
    public function donwload(Request $request, $type)
    {
        $resources = [];
        $resources['records'] = MovResource::collection($this->getRecords($request->all())->get())->toArray($request);
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'FARMOVIMIENTO', 'GEN_EXCEL_MOV_FARM', '');


        return (new CommonExport())->resources($resources, 'excel.Farmacia.Movimientos')->download('Movimientos de farmacia' . Carbon::now() . '.xlsx');
    }

    private function getRecords(array $request)
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $empleadosId = json_decode($request['empleadosId']);
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $farmaciaId = $request['farmaciaId'];
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = FarmMovimientoDetalle::selectRaw('farmMovimientoDetalle.*')
            ->with(['movimiento.venta', 'insumo'])
            ->leftJoin('farmMovimiento AS FM', function ($join) {
                $join->on('farmMovimientoDetalle.MovNumero', '=', 'FM.MovNumero');
                $join->on('farmMovimientoDetalle.MovTipo', '=', 'FM.MovTipo');
            })
            ->leftJoin('farmMovimientoVentas AS FMV', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMV.movNumero');
                $join->on('FM.MovTipo', '=', 'FMV.movTipo');
            })
            ->leftJoin('farmMovimientoNotaIngreso AS FMNI', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMNI.MovNumero');
                $join->on('FM.MovTipo', '=', 'FMNI.MovTipo');
            })
            ->orderBy('FM.fechaCreacion', 'DESC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->orderBy('farmMovimientoDetalle.Item')
            ->whereRaw("FM.fechaCreacion BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        if ($request['atencionIds']) {
            $query->where(function ($q) use ($atencionNros) {
                $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
                $q->whereIn('FMNI.idCuentaAtencion', $atencionNros,'or');
            });
        }
        if ($request['empleadosId']) {
            $query = $query->whereIn('IdEmpleadoArchivo', $empleadosId);
        }
        if ($farmaciaId) {
            $query->where(function ($q) use ($farmaciaId) {
                $q->where('FM.idAlmacenDestino', $farmaciaId);
                $q->orWhere('FM.idAlmacenOrigen', $farmaciaId);
            });
        }
        return $query;
    }
}
