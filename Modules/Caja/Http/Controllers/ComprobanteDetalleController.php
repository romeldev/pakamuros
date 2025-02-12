<?php

namespace Modules\Caja\Http\Controllers;

use App\Exports\CommonExport;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Http\Resources\ComprobanteDetalleResource;
use Modules\Caja\Models\CajaEstadoComprobante;
use Modules\Caja\Models\ComprobantePagoDetalle;

class ComprobanteDetalleController extends Controller
{
    public function filter()
    {
        $meta['comprobanteEstados'] = CajaEstadoComprobante::displaySelect();
        return response()->json($meta);
    }

    public function index(Request $request)
    {
        $query = $this->getData($request);
        return ComprobanteDetalleResource::collection($query->paginate());
    }

    public function pdf(Request $request)
    {
        //fix pcre.backtrack_limit 1000000
        ini_set('pcre.backtrack_limit', 10000000);
        ini_set('memory_limit', '-1');
        $query = $this->getData($request);
        $data = ComprobanteDetalleResource::collection($query->get())->resolve();
        $data = collect($data)->groupBy('CodigoUnificado')->toArray();
        //short by value of sum cantidad in each group
        usort($data, function ($a, $b) {
            return array_sum(array_column($b, 'Cantidad')) <=> array_sum(array_column($a, 'Cantidad'));
        });

        $mpdf = mpdfclass(['margin_top'=> 22]);
        $mpdf->loadHeaderView('pdf.common.header_landscape');
        $mpdf->loadView('caja::pdf.comprobante_detalle', compact('data'));
        return $mpdf->stream();
    }

    public function excel(Request $request)
    {

        $query = $this->getData($request);
        $resources['records'] = ComprobanteDetalleResource::collection($query->get())->resolve();
        $resources['headers'] = $this->headersExcel();

        return (new CommonExport())->resources($resources)->download('Productos Detallados' . Carbon::now() . '.xlsx');
    }

    public function getData($request)
    {
        $query = ComprobantePagoDetalle::with(['estadoComprobante','turno','cajero'])
            // ->whereRaw("FechaCobranza BETWEEN {ts'$date_ini'} AND {ts'$date_end'}")
            ->orderBy('IdComprobantePago', 'DESC');
        isset($request->fechaInicio) && $query->whereDate('FechaCobranza', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaCobranza', '<=', $request->fechaFin);
        if (isset($request->tipo)) {
            $request->tipo == 'BIEN' && $query->whereNotNull('IdProducto');
            $request->tipo == 'SERVICIO' && $query->whereNotNull('IdProductoSrv');
        }
        isset($request->estadoId) && $query->where('IdEstadoComprobante', $request->estadoId);
        return $query;
    }
    private function headersExcel()
    {
        return [
            ['value' => 'NroSerie', 'text' => 'NroSerie'],
            ['value' => 'NroDocumento', 'text' => 'NroDocumento'],
            ['value' => 'RazonSocial', 'text' => 'RazonSocial'],
            ['value' => 'RUC', 'text' => 'RUC'],
            ['value' => 'EstadoComprobante', 'text' => 'EstadoComprobante'],
            ['value' => 'IdCuentaAtencion', 'text' => 'N°Cuenta'],
            ['value' => 'Caja', 'text' => 'Caja'],
            ['value' => 'Cajero', 'text' => 'Cajero'],
            ['value' => 'Turno', 'text' => 'Turno'],
            ['value' => 'FechaCobranza', 'text' => 'FechaCobranza'],
            ['value' => 'Dctos', 'text' => 'Dctos'],
            ['value' => 'Exoneraciones', 'text' => 'Exoneraciones'],
            ['value' => 'Paciente', 'text' => 'Paciente'],
            ['value' => 'CodigoCPT', 'text' => 'CodigoCPT'],
            ['value' => 'Codigo', 'text' => 'Codigo'],
            ['value' => 'Nombre', 'text' => 'Nombre'],
            ['value' => 'Cantidad', 'text' => 'Cantidad'],
            ['value' => 'PrecioUnitario', 'text' => 'PrecioUnitario'],
            ['value' => 'Importe', 'text' => 'Importe'],
            ['value' => 'MovNumero', 'text' => 'MovNumero'],
            ['value' => 'MovTipo', 'text' => 'MovTipo'],
        ];
    }
}
