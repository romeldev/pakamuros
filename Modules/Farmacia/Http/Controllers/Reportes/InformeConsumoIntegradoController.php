<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\SaldoLoteCalcResource;
use Modules\Farmacia\Models\FarmMovimientoDetalle;

class InformeConsumoIntegradoController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request->all());
        $records = $query->paginate($request->per_page ?? 10);
        return SaldoLoteCalcResource::collection($records);
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $filtros = $request->all();
        $data = $this->getData($filtros)->get();
        if ($formato === 'pdf') {
            $mpdf = new MPDFClass(['margin_top' => 22, 'format' => 'Legal']);
            $resources['records'] = SaldoLoteCalcResource::collection($data)->resolve();
            $mpdf->loadHeaderView('farmacia::layouts.oficio.header');
            $mpdf->loadView('farmacia::reports.saldoLoteCalc.saldoLoteCalcGroupedPdf', compact('resources', 'filtros'));
            // return view('farmacia::reports.saldoLoteCalc.saldoLoteCalcPdf', compact('resources', 'filtros'));
            return $mpdf->stream('Saldo de farmacia por Lote Calculados ' . Carbon::now() . '.pdf');
        } else {
            $resources['records'] = SaldoLoteCalcResource::collection($data)->resolve();
            $resources['filtros'] = $filtros;
            return (new CommonExport())->resources($resources, 'farmacia::reports.saldoLoteCalc.saldoLoteCalcExcel')->download('Saldo de farmacia por Lote Calculados' . Carbon::now() . '.xlsx');
        }
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query =  FarmMovimientoDetalle::with([
            'Bien',
            'TipoSalida',
            'Devoluciones',
        ])
            ->whereHas('Movimiento', function ($q) use ($request) {
                $q->where('MovTipo', 'S')
                    ->where('fechaCreacion', '>=', $request['fechaInicio'])
                    ->where('fechaCreacion', '<=', $request['fechaFin']);
            });

        isset($request['IdTipoSalida']) &&  $query->where('IdTipoSalidaBienInsumo', $request['IdTipoSalida']);
        isset($request['codigo']) &&  $query->wherehas('Bien', function ($q) use ($request) {
            $q->where('Codigo', $request['codigo']);
        });
        isset($request['almacenId']) &&  $query->whereHas('Movimiento', function ($q) use ($request) {
            $q->where('idAlmacenOrigen', $request['almacenId']);
        });


        return $query;
    }
}
