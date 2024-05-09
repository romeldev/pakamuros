<?php

namespace Modules\Common\Http\Controllers;

use App;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Exports\CommonExport;
use Modules\SISPRO\Models\Fua;
use Illuminate\Routing\Controller;
use Modules\Common\Models\Consentimiento;

use Modules\SISPRO\Models\CatalogoManual;
use Modules\Caja\Models\CajaEstadoComprobante;
use Modules\Caja\Models\ComprobantePagoDetalle;
use Modules\Common\Http\Resources\ConsentimientoResource;
use Modules\Caja\Http\Resources\ComprobanteDetalleResource;

class ConsentimientoReporteController extends Controller
{
    public function filter()
    {
        $meta['comprobanteEstados'] = CajaEstadoComprobante::displaySelect();
        return response()->json($meta);
    }

    public function records(Request $request)
    {
        $query = $this->getData($request);
        return ComprobanteDetalleResource::collection($query->paginate());
    }

    public function pdf($id)
    {
        $iddatos = $id;

        ini_set('pcre.backtrack_limit', 10000000);
        $mpdf = mpdfclass(['margin_top'=> 20]);
        $mpdf->loadHeaderView('pdf.common.header_landscape');
   //     $mpdf->loadView('caja::pdf.comprobante_detalle', compact('data'));
          $mpdf->loadView('acogida::reports.formato.consentimiento', compact('iddatos'));
        return $mpdf->stream();
    }
    
  


    public function getData($request)
    {
        // $periodo = perdiodohelper($request->all())->getPeriod('Y-m-d H:i:s');
        // $date_ini = $periodo->start;
        // $date_end = $periodo->end;
        // $query = ComprobantePagoDetalle::all();
        $query = Consentimiento::query();
            // ->whereRaw("FechaCobranza BETWEEN {ts'$date_ini'} AND {ts'$date_end'}")
            // ->orderBy('IdComprobantePago', 'DESC');
        // if (isset($request->tipo)) {
        //     $request->tipo == 'BIEN' && $query->whereNotNull('IdProducto');
        //     $request->tipo == 'SERVICIO' && $query->whereNotNull('IdProductoSrv');
        // }
        // isset($request->comprobanteEstadoId) && $query->where('IdEstadoComprobante', $request->comprobanteEstadoId);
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
