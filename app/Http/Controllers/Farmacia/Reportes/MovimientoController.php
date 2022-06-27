<?php

namespace App\Http\Controllers\Farmacia\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Exports\HC\MovExport;
use App\Http\Resources\Farm\MovResource;
use App\Models\Facturacion\FarmMovimientoDetalle;
use App\Models\HistoriaClinica\MovimientoHistoriaClinica;
use App\Models\Servicio;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return MovResource::collection($records->paginate($request->per_page));
    }
    public function filters(Request $request)
    {
        $meta = [];
        $meta['empleados'] = User::Orderby('ApellidoPaterno')->Orderby('ApellidoMaterno')->CanBarItem('MovimientoHistoria')
            ->DisplaySelect();
        $meta['serviciosDestino'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        return response()->json($meta);
    }
    public function donwload(Request $request, $type)
    {
        $resources = [];
        $resources['records'] = MovResource::collection($this->getRecords($request->all())->get())->toArray($request);
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'HC', 'GENERAR_EXCEL_MOV', '');


        return (new MovExport())->resources($resources)->download('Movimientos de Historia Clinica' . Carbon::now() . '.xlsx');
    }

    public function movimientosVencidos(Request $request)
    {
        $resources = $this->getRecords($request->all())->get()->transform(function ($item) {
            $tipoServ = $item->destino->tipoServicio;
            return [
                'NroHc' => $item->paciente->NroHistoriaClinica,
                'tipo'   => $tipoServ->Abreviatura,
                'horas'  => $item->destino->tipoServicio->Abreviatura,
                'showAlert' => $item->funShowAlert($tipoServ),
            ];
        });
        $resources = collect($resources)->where('showAlert', true);
        $resources = $resources->groupBy('tipo');
        $resources = $resources->map(function ($item) {
            return [
                'tipo' => $item[0]['tipo'] ?? '',
                'cantidad' => count($item)
            ];
        });
        return response()->json(array_values($resources->toArray()));
    }
    private function getRecords(array $request)
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $empleadosId = json_decode($request['empleadosId']);
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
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
            })->orderBy('FM.fechaCreacion', 'DESC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->orderBy('farmMovimientoDetalle.Item')
            ->whereRaw("FM.fechaCreacion BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        if ($request['atencionIds']) {
            $query->whereIn('FMV.idCuentaAtencion', $atencionNros);
        }
        if ($request['empleadosId']) {
            $query = $query->whereIn('IdEmpleadoArchivo', $empleadosId);
        }
        return $query;
    }
}
