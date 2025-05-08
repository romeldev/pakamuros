<?php

namespace Modules\Refcon\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Modules\Refcon\Http\Requests\BandejaReferidoEnviadoRequest;
use Modules\Refcon\Http\Requests\RecibirCitaRequest;
use Modules\Refcon\Models\RecibirCita;
use Modules\Refcon\Services\RefconServiceImpl;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Modules\Refcon\Http\Resources\RecibirCitaShowResource;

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

    public function buscarCuentaRecibirCita(Request $request){
        $atencion = Atencion::where('IdCuentaAtencion', $request->NroCuenta)->first();
        $recibirCita = new RecibirCita();
        $recibirCita->build($atencion);
        return new RecibirCitaShowResource($recibirCita);
    }

    
}
