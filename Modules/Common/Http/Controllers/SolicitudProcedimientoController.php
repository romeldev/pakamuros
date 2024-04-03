<?php

namespace Modules\Common\Http\Controllers;

use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\SolicitudProcedimientoResource;
use Modules\Common\Http\Requests\SolicitudProcedimientoRequest;
use Modules\Common\Models\SolicitudProcedimiento;

class SolicitudProcedimientoController extends Controller
{
    public function index(Request $request)
    {

    }

    public function store(SolicitudProcedimientoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $solicitudProcedimiento = (new SolicitudProcedimiento())->saveData($request);
            // return new SolicitudProcedimientoResource($solicitudProcedimiento);
            DB::connection('sigh')->commit();
            return new SolicitudProcedimientoResource($solicitudProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(SolicitudProcedimientoRequest $request, SolicitudProcedimiento $solicitudProcedimiento)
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

    public function show(SolicitudProcedimiento $solicitudProcedimiento)
    {
        return new SolicitudProcedimientoResource($solicitudProcedimiento);
    }

    public function destroy(SolicitudProcedimiento $solicitudProcedimiento)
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
