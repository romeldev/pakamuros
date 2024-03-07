<?php

namespace Modules\Common\Http\Controllers;

use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\SolicitudProcedimientoResource;
use Modules\Common\Http\Requests\SolicitudProcedimientoCabRequest;
use Modules\Common\Models\SolicitudProcedimientoCab;

class SolicitudProcedimientoCabController extends Controller
{
    public function store(SolicitudProcedimientoCabRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $solicitudProcedimiento = (new SolicitudProcedimientoCab())->saveData($request);
            DB::connection('sigh')->commit();
            return new SolicitudProcedimientoResource($solicitudProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(SolicitudProcedimientoCabRequest $request, SolicitudProcedimientoCab $solicitudProcedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $solicitudProcedimiento->saveData($request);
            // return new SolicitudProcedimientoResource($solicitudProcedimiento);
            DB::connection('sigh')->commit();
            return new SolicitudProcedimientoResource($solicitudProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SolicitudProcedimientoCab $solicitudProcedimiento)
    {
        return new SolicitudProcedimientoResource($solicitudProcedimiento);
    }

    public function destroy(SolicitudProcedimientoCab $solicitudProcedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $solicitudProcedimiento->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticket(Request $request, SolicitudProcedimiento $solicitudProcedimiento)
    {
        $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
        $view = view('common::reports.solicitud-procedimiento', compact('solicitudProcedimiento','usuarioImprime'))->render();

        if($request->format=='html'){
            return $view;
        }
        return TicketGenerator::make($view, 80, 90);
    }
}
