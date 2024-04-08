<?php

namespace Modules\Caja\Http\Controllers;

use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Http\Resources\ComprobanteDocResource;
use Modules\Caja\Models\Caja;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\CajaEstadoComprobante;
use Modules\Caja\Models\CajaTurno;
use Modules\Caja\Models\Documento;

class GestionController extends Controller
{
    public function filter(Request $request)
    {
        $meta = [];
        $meta['cajas'] = Caja::DisplaySelect();
        $meta['turnos'] = CajaTurno::DisplaySelect();
        $meta['cajeros'] = User::CanBarItem(['GestionCaja'])->DisplaySelect();
        $meta['series'] = Documento::DisplaySeries();
        $meta['estados'] = CajaEstadoComprobante::DisplaySelect();
        return $meta;
    }

    public function records(Request $request)
    {
        //dd($request->all());
        $records = $this->getData($request);
        return ComprobanteDocResource::collection($records->paginate($request->per_page));
    }

    public function document(CajaComprobantePago $doc, $format)
    {
        $doc->load([
            'caja', 'turno', 'cajero', 'formaPago',
            'paciente', 'estadoComprobante', 'tipoOrden', 'farmacia'
        ]);
        return $doc->getTicket($format);
    }

    public function getData($request)
    {
        $ruc = $request->RUC;
        $query = CajaComprobantePago::with([
            'caja',
            'turno',
            'cajero',
            'formaPago',
            'paciente',
            'estadoComprobante',
            'tipoOrden',
            'farmacia'
        ])
            // ->whereRaw("FechaCobranza BETWEEN {ts'$date_ini'} AND {ts'$date_end'}")
            // ->whereDate('FechaCobranza', '>=', $date_ini)
            // ->whereDate('FechaCobranza', '<=', $date_end)
            ->orderBy('IdComprobantePago', 'desc');

        isset($request->caja_id) && $query->where('idCaja', $request->caja_id);
        isset($request->fechaInicio) && $query->whereDate('FechaCobranza', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaCobranza', '<=', $request->fechaFin);
        isset($request->serie) && $query->where('NroSerie', $request->serie);
        isset($request->hc) && $query->whereHas('paciente', function ($query) use ($request) {
            $query->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->numero) && $query->where('NroDocumento', str_pad($request->numero, 6, "0", STR_PAD_LEFT));
        isset($request->cajero_id) && $query->where('IdCajero', $request->cajero_id);
        isset($request->turno_id) && $query->where('idTurno', $request->turno_id);
        isset($request->estado_id) && $query->where('IdEstadoComprobante', $request->estado_id);
        isset($request->razon) && $query->where('RazonSocial', 'like', '%' . $request->razon . '%');
        isset($ruc) && $query->where('RUC', $ruc);
        return $query;
    }
}
