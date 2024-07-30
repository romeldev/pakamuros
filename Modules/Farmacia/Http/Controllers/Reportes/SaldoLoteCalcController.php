<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\SaldoLoteCalcResource;

class SaldoLoteCalcController extends Controller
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

    private function getData($request): \Illuminate\Database\Query\Builder
    {
        ini_set('memory_limit', '-1');
        $query =  DB::connection('sigh')
            ->table('SaldoCalcView')
            ->select('SaldoCalcView.*', 'INS.Codigo', 'INS.Nombre as Insumo', 'ALM.descripcion as Almacen', 'TIPO.tipo as TipoSalida')
            ->leftJoin('FactCatalogoBienesInsumos as INS', 'SaldoCalcView.idProducto', '=', 'INS.IdProducto')
            ->leftJoin('farmAlmacen as ALM', 'SaldoCalcView.IdAlmacen', '=', 'ALM.idAlmacen')
            ->leftJoin('farmTipoSalidaBienInsumo as TIPO', 'SaldoCalcView.IdTipoSalidaBienInsumo', '=', 'TIPO.IdTipoSalidaBienInsumo')
            ->orderBy('ALM.descripcion', 'ASC')
            ->orderBy('INS.Nombre', 'ASC')
            ->orderBy('SaldoCalcView.Lote', 'ASC');

        isset($request['IdTipoSalida']) &&  $query->where('SaldoCalcView.IdTipoSalidaBienInsumo', $request['IdTipoSalida']);
        isset($request['almacenId']) &&  $query->where('ALM.IdAlmacen', $request['almacenId']);
        isset($request['negativos']) && $request['negativos'] == 'true' &&  $query->where('SaldoCalcView.Saldo', '<', 0);
        isset($request['hideStockZero']) && $request['hideStockZero'] == 1 &&  $query->where('SaldoCalcView.Saldo', '>', 0);
        isset($request['codigo']) &&  $query->where('INS.Codigo',  $request['codigo']);


        return $query;
    }
}
