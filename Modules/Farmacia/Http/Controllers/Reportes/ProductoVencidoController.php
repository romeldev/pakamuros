<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\KardexResource;
use Modules\Farmacia\Http\Resources\ProductoVencidoResource;
use Modules\Farmacia\Models\SaldoDetallado;

class ProductoVencidoController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request->all())->get();
        $records = $records->sortBy('Producto.Nombre');

        return response()->json(ProductoVencidoResource::collection($records));
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $filtros = $request->all();
        $query = $this->getData($filtros);
        $data = $query->get();
        $data = $data->sortBy('Producto.Nombre');
        $resources['records'] = ProductoVencidoResource::collection($data)->resolve();
        if ($formato === 'pdf') {
            $mpdf = new MPDFClass(['margin_top' => 22, 'format' => 'Legal', 'orientation' => 'P']);
            $mpdf->loadHeaderView('farmacia::layouts.oficio.header');
            $mpdf->loadView('farmacia::reports.productoVencido.productoVencidoPdf', compact('resources', 'filtros'));
            return $mpdf->stream('Productos vencidos' . Carbon::now() . '.pdf');
        } else {
            $resources['filtros'] = $filtros;
            return (new CommonExport())->resources($resources, 'farmacia::reports.productoVencido.productoVencidoExcel')
                ->download('Productos vencidos' . Carbon::now() . '.xlsx');
        }
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $tiempoVigencia = $request['TiempoVigencia'] ?? 0;
        $query = SaldoDetallado::query()
            ->with([
                'TipoSalida',
                'Producto',
                'Almacen',
            ])
            ->where('Cantidad', '>', 0)
            ->whereDate('FechaVencimiento', '<=', Carbon::now()->addDays($tiempoVigencia));

        isset($request['almacenId']) && $query->where('idAlmacen', $request['almacenId']);
        isset($request['lote']) && $query->where('Lote', 'like', $request['lote'] . "%");
        isset($request['codigo']) && $query->whereHas('Producto', function ($query) use ($request) {
            $query->where('Codigo', $request['codigo']);
        });

        return $query;
    }
}
