<?php

namespace Modules\His\Http\Controllers;

use App\Services\ServicioHisMinsa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\His\Http\Requests\HisSendRequest;
use Modules\His\Models\HisAtencion;
use Modules\His\Models\HisSend;

class HisMinsaController extends Controller
{   
    public function send(HisSendRequest $request, HisSend $his){
        try {
            $his->savePersonalRegistra();
            $trama = $his->trama();
            $resp = ServicioHisMinsa::registrarAtencion($trama);
            $response = $his->saveResponse($resp, $trama, HisAtencion::ACCION_NUEVO);
            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(HisSend $his){

        $trama = $his->trama();
        $resp = ServicioHisMinsa::registrarAtencion($trama);
        return $his->saveResponse($resp, $trama, HisAtencion::ACCION_ACTUALIZAR);  
    }
    
    public function delete(Request $request){

        try {
            $his = HisSend::find($request->Id);
            $trama = $his->tramaDelete();
            $resp = ServicioHisMinsa::eliminarAtencion($trama);
            $response = $his->saveResponse($resp, $trama, HisAtencion::ACCION_ELIMINAR);  
            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

    }

    public function listarPeriodos(){
        try {
            $data = ServicioHisMinsa::listarPeriodos();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(),500);
        }
    }

    public function consultarPeriodo(Request $request){
        $request->validate([
            'Fecha' => 'required|date'
        ]);

        try {
            $fecha = Carbon::create($request->Fecha);
            $data = ServicioHisMinsa::consultarPeriodo($fecha->format('Ymd'));
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(),500);
        }

    }

    public function viewTrama(HisSend $his){
        try {
            $trama = $his->trama(true);
            return response()->json($trama);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(),500);
        }
    }
    
}
