<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\Services\TicketGenerator;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\SolicitudProcedimiento;
use App\SIGH\SIGHNegocios\SolicitudProcAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\SolicitudProcedimientoRequest;
use Modules\Emergencia\Http\Resources\SolicitudProcedimientoResource;


class SolicitudProcController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdCuenta' => 'required',
        ]);

        $data = SolicitudProcedimiento::with(['producto'])->where('IdCuenta', $request->IdCuenta)->get();
        return SolicitudProcedimientoResource::collection($data);
    }

    public function store(SolicitudProcedimientoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            dd('NO USED');
            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(SolicitudProcedimientoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            SolicitudProcAdmin::saveData(now(), $request->IdCuenta, $request->detalles);

            $data = SolicitudProcedimiento::with(['producto'])->where('IdCuenta', $request->IdCuenta)->get();

            // return SolicitudProcedimientoResource::collection($data);
            DB::connection('sigh')->commit();
            return SolicitudProcedimientoResource::collection($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SolicitudProcedimiento $receta)
    {
        return new SolicitudProcedimientoResource($receta);
    }

    public function destroy(SolicitudProcedimientoAdmin $receta)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            dd('NO USED');
            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticket(Request $request)
    {
        $atencion = Atencion::with('solicitudesProcedimientos.producto')->firstWhere('IdCuentaAtencion', $request->IdCuenta);
        $view = view('emergencia::tickets.solicitud', compact('atencion'))->render();
        // return $view;
        return TicketGenerator::make($view, 80, 90);
    }
}
