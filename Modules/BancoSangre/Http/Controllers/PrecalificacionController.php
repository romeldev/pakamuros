<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\PrecalificacionDetalle;
use Modules\BancoSangre\Models\Solicitud;

class PrecalificacionController extends Controller
{
    public function store(Request $request)
    {
        $solicitud = Solicitud::findOrFail($request->solicitud_id);
        $precalificacion = PrecalificacionDetalle::create($request->all());
        $solicitud->precalificacion_id = $precalificacion->id;
        $solicitud->especialista_validador_id = auth()->user()->IdEmpleado;
        if ($precalificacion->id == 2) {
            $solicitud->codigoDonante = Solicitud::generateCodigoDon();
        }
        $solicitud->save();
        auditStore($precalificacion, 'Registrar', $precalificacion->id, $request->precalificacion_id, false);
        event(new SolicitudDonacionEvent($solicitud, 'precalificacion'));
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(Request $request,PrecalificacionDetalle $precalificacion)
    {
        $precalificacion->precalificacion_id = $request->precalificacion_id;
        $precalificacion->permanencia_id = $request->permanencia_id;
        $precalificacion->tiempo = $request->tiempo;
        $precalificacion->fecha_habilitacion = $request->fecha_habilitacion;
        $precalificacion->motivo = $request->motivo;
        $precalificacion->save();
        $solicitud = Solicitud::findOrFail($request->solicitud_id);
        if ($request->precalificacion_id == 2 && $solicitud->codigoDonante == null) {
            $solicitud->codigoDonante = Solicitud::generateCodigoDon();
        }
        $solicitud->precalificacion_id = $request->precalificacion_id;
        $solicitud->save();
        event(new SolicitudDonacionEvent($solicitud, 'precalificacion','actualizo'));
        auditStore($precalificacion, 'Editar', $precalificacion->id, $request->precalificacion_id, false);

        return response()->json(new BSSolicitudResource($solicitud));
    }
}
