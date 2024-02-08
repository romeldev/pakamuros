<?php

namespace Modules\BancoSangre\Http\Controllers\Seleccion;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\PreCalificacionReq;
use Modules\BancoSangre\Http\Resources\Seleccion\PreCalificacionShowResource;
use Modules\BancoSangre\Models\PrecalificacionDetalle;

class PreCalificacionController extends Controller
{
    public function store(PreCalificacionReq $request)
    {
        DB::beginTransaction();
        try {
            $precalificacion = PrecalificacionDetalle::find($request->id) ?? new PrecalificacionDetalle();
            $precalificacion = $precalificacion->storeOrUpdate($request->all());
            DB::commit();
            auditStore($precalificacion, 'REGISTRO');
            event(new SolicitudDonacionEvent($precalificacion->solicitud, 'precalificacion','actualizo'));
            return response()->json(PreCalificacionShowResource::make($precalificacion));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(PreCalificacionReq $request, PrecalificacionDetalle $precalificacion)
    {
        $precalificacion->storeOrUpdate($request->all());
        auditStore($precalificacion, 'ACTUALIZO');
        event(new SolicitudDonacionEvent($precalificacion->solicitud, 'precalificacion','actualizo'));
        return response()->json(PreCalificacionShowResource::make($precalificacion));
    }

    public function show(PrecalificacionDetalle $precalificacion)
    {
        return response()->json(PreCalificacionShowResource::make($precalificacion));
    }
}
