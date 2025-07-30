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
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Http\Requests\RecibirCitaBuscarCuentaRequest;
use Modules\Refcon\Http\Requests\RecibirCitaByAtencionRequest;
use Modules\Refcon\Http\Requests\RecibirReferenciaPacienteBuscarCuentaRequest;
use Modules\Refcon\Http\Requests\RecibirReferenciaPacienteRequest;
use Modules\Refcon\Http\Resources\RecibirCitaShowResource;
use Modules\Refcon\Http\Resources\RecibirReferenciaPacienteShowResource;
use Modules\Refcon\Models\RecibirReferenciaPaciente;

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

    public function sendRecibirCita(RecibirCitaRequest $request){

        DB::beginTransaction();
        try {
            $res = (new RecibirCita())->enviar($request);
            DB::commit();
            return response()->json($res);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function sendRecibirCitaByAtencion(RecibirCitaByAtencionRequest $request, Atencion $atencion){

         DB::beginTransaction();
        try {
            $res = (new RecibirCita())->enviarByAtencion($atencion);
            DB::commit();
            return response()->json($res);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function sendRecibirReferenciaPaciente(RecibirReferenciaPacienteRequest $request){

        DB::beginTransaction();
        try {
            $res = (new RecibirReferenciaPaciente())->enviar($request);
            DB::commit();
            return response()->json($res);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function buscarCuentaRecibirCita(RecibirCitaBuscarCuentaRequest $request){
        $atencion = Atencion::where('IdCuentaAtencion', $request->IdCuenta)->first();
        $data =  new RecibirCitaShowResource($atencion);
        return response()->json($data);
    }

    public function buscarCuentaRecibirReferenciaPaciente(RecibirReferenciaPacienteBuscarCuentaRequest $request){
        $atencion = Atencion::where('IdCuentaAtencion', $request->IdCuenta)->first();
        $data =  new RecibirReferenciaPacienteShowResource($atencion);
        return response()->json($data);
    }

    public function tramaRecibirCita(Atencion $atencion)
    {
        return response()->json($atencion->buildTramaRecibirCita());
    }

    
}
