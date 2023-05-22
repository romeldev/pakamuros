<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Http\Resources\SolicitudInsumoResource;
use Modules\Enfermeria\Http\Requests\SolicitudInsumoRequest;
use Modules\Enfermeria\Models\SolicitudInsumo;

class SolicitudInsumoController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = SolicitudInsumo::where('IdAtencion', $request->IdAtencion)
            ->with([
                'Empleado',
                'Estancia.Servicio',
                'SolicitudInsumoDetalles.Producto',
            ])
            ->orderBy('Fecha', 'desc')
            ->get();

        return SolicitudInsumoResource::collection($data);
    }

    public function store(SolicitudInsumoRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $solicitudInsumo = (new SolicitudInsumo())->saveData($request);
            // return new SolicitudInsumoResource($solicitudInsumo);
            DB::connection()->commit();
            return new SolicitudInsumoResource($solicitudInsumo);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SolicitudInsumo $solicitudInsumo)
    {
        return new SolicitudInsumoResource($solicitudInsumo);
    }

    public function update(SolicitudInsumoRequest $request, SolicitudInsumo $solicitudInsumo)
    {
        DB::connection()->beginTransaction();
        try {
            $solicitudInsumo->saveData($request);
            // return new SolicitudInsumoResource($solicitudInsumo);
            DB::connection()->commit();
            return new SolicitudInsumoResource($solicitudInsumo);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(SolicitudInsumo $solicitudInsumo)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $solicitudInsumo->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function ticket(SolicitudInsumo $solicitudInsumo)
    {
        $view = view('enfermeria::reports.solicitudInsumo.ticket', compact('solicitudInsumo'))->render();
        // return $view;
        return TicketGenerator::make($view, 80, 90);
    }
}
