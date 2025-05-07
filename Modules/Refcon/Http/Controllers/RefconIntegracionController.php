<?php

namespace Modules\Refcon\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Modules\Refcon\Http\Requests\BandejaReferidoEnviadoRequest;
use Modules\Refcon\Http\Requests\RecibirCitaRequest;
use Modules\Refcon\Models\RecibirCita;
use Modules\Refcon\Services\RefconServiceImpl;

class RefconIntegracionController extends Controller
{
    public function bandejaEnviados(BandejaReferidoEnviadoRequest $request){

        $data = [
            'codUnicoOrigen' => $request->CodigoIpressOrigen,
            'upsOrigen' => $request->CodigoUpsOrigen,
            'fechaInicio' => Carbon::create($request->FechaInicio)->format('Ymd'),
            'fechaFin' => Carbon::create($request->FechaFin)->format('Ymd'),
            'limite' => $request->Limite,
            'pagina' => $request->Pagina,

        ];
        $servicio = new RefconServiceImpl();

        $res = $servicio->consultaBandejaReferidosEnviados($data);
        return response()->json($res);

    }

    public function recibirCita(RecibirCitaRequest $request){

        $trama = (new RecibirCita())->trama($request);
        $resp = (new RefconServiceImpl())->recibirCita($trama);


    }

    
}
