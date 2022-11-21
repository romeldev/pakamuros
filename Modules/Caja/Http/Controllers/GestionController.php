<?php

namespace Modules\Caja\Http\Controllers;

use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Http\Resources\GestionResource;
use Modules\Caja\Models\Caja;
use Modules\Caja\Models\CajaComprobantePago;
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
     return $meta;
   }

   public function records(Request $request)
   {
    //dd($request->all());
     $records = $this->getData($request);
     return GestionResource::collection($records->paginate());
   }

   public function getData($request){
    $periodo = perdiodohelper($request->all())->getPeriod('Y-m-d H:i:s');
    $date_ini = $periodo->start;
    $date_end = $periodo->end;

    $query = CajaComprobantePago::with(['caja','turno','cajero','formaPago','paciente','estadoComprobante','tipoOrden','farmacia'])
    ->whereRaw("FechaCobranza BETWEEN {ts'$date_ini'} AND {ts'$date_end'}")
    ->orderBy('IdComprobantePago', 'desc');


    isset($request->caja_id) && $query->where('idCaja', $request->caja_id);
    isset($request->serie) && $query->where('NroSerie', $request->serie);
    isset($request->hc) && $query->where('NroSerie', $request->hc);
    isset($request->numero) && $query->where('NroDocumento', $request->numero);
    isset($request->cajero_id) && $query->where('IdCajero', $request->cajero_id);
    isset($request->turno_id) && $query->where('idTurno', $request->turno_id);
    return $query;
   }
}
