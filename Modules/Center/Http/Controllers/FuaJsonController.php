<?php

namespace Modules\Center\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Center\Http\Resources\FuaJsonAtencionResource;
use Modules\Center\Http\Resources\FuaJsonResource;
use Modules\Center\Models\FuaJson;
use Modules\Center\Services\FuaServiceJson;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\EstadoFua;

class FuaJsonController extends Controller
{
    public function index(Request $request)
    {
        $data = FuaJson::query()
            ->with('Fua')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return FuaJsonResource::collection($data);
    }

    public function store(Fua $fua)
    {
        DB::beginTransaction();
        try {
            $fuaJson = FuaJson::generate($fua);
            // return $fuaJson;
            DB::commit();
            return $fuaJson;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function atenciones(Request $request)
    {
        $data = Fua::query()
            ->with('FuaJson')
            // ->doesntHave('FuaJson')
            ->where('IdEstado', EstadoFua::ENVIADO)
            ->when($request->Servicio, function($query, $value){
                $query->where('CodigoPrestacion', $value);
            })
            ->when($request->Fecha, function($query, $value){
                $query->whereDate('FechaAtencion', $value);
            })
            ->when($request->Estado != 'N' && $request->Estado, function($query) use($request) {
                $value = $request->Estado;
                $query->whereHas('FuaJson', function($query) use ($value){
                    $query->where('Status', $value);
                });
            })
            ->when($request->Estado == 'N', function($query) {
                $query->doesntHave('FuaJson');
            })
            ->orderBy('FechaAtencion', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return FuaJsonAtencionResource::collection($data);
    }

    public function send(Fua $fua)
    {
        // Genera payload
        $fuaService = new FuaServiceJson();
        $fuaService->setFua($fua);
        $payload = $fuaService->build();

        // Enviar trama
        $fuaService = new FuaServiceJson();
        $response = $fuaService->send($payload);
        $responsePayload = $response->json();
        $guid = $response['data']['guid']?? null;
        $responseCode = $response->status();

        if($responseCode == 200 && $guid) {
            $fuaJson = FuaJson::updateOrCreate(['IdFua' => $fua->IdFua], [
                'Payload' => $payload,
                'Status' => FuaJson::STATUS_SENT,
                'Guid' => $guid,
                'ResponseCode' => $responseCode,
                'ResponsePayload' => $responsePayload,
                'SentAt' => now(),
                'StatusCheckedAt' => null,
                'StatusPayload' => null,
            ]);
        }

        return response()->json([
            'responseCode' => $responseCode,
            'responsePayload' => $responsePayload,
            'item' => new FuaJsonAtencionResource($fua->load('FuaJson')),
        ]);
    }

    public function checkStatus(Fua $fua)
    {
        $fuaJson = $fua->FuaJson;

        $fuaService = new FuaServiceJson();
        $response = $fuaService->checkStatus($fuaJson->Guid);

        $responseCode = $response->status();
        $responsePayload = $response->json();


        $fuaStatus = $responsePayload['data'][0]['idEstado']?? null;


        if($responseCode == 200 && $fuaStatus) {
            $fuaJson->Status = FuaJson::STATUS_SENT;
            $fuaJson->StatusCheckedAt = now();
            $fuaJson->StatusPayload = $responsePayload;
            $fuaJson->Status = $fuaStatus;
            $fuaJson->save();
        }

        return response()->json([
            'responseCode' => $responseCode,
            'responsePayload' => $responsePayload,
            'item' => new FuaJsonAtencionResource($fua),
        ]);
    }

    public function trama(Fua $fua)
    {
        // Genera payload
        $fuaService = new FuaServiceJson();
        $fuaService->setFua($fua);
        $payload = $fuaService->build();

        return response()->json([
            'data' => $payload
        ]);
    }
}