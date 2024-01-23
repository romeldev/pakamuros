<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\ExamenFisico;
use Modules\BancoSangre\Models\Respuestaencvf;
use Modules\BancoSangre\Models\RespuestaRePregunta;
use Modules\BancoSangre\Models\Solicitud;

class CuestEntrevController extends Controller
{
    public function store(Request $request)
    {
        $solicitud_id = $request->solicitud_id;
        $solicitud = Solicitud::find($solicitud_id);
        DB::beginTransaction();
        try {
            collect($request->respuestasEntrevistador)->each(function ($item) use ($solicitud_id) {
                $item = needle($item);
                $respuestaEnc = Respuestaencvf::create([
                    'preguntavf_id' => $item->id,
                    'solicitud_id' => $solicitud_id,
                    'respuestavf_id' => null,
                    'respuesta' => $item->respuesta,
                ]);

                auditStore($respuestaEnc, 'Registrar', $respuestaEnc->id, $item->respuesta, false);
                if ($item->tiene_repregunta && $item->respuesta) {
                    collect($item->respuestasRePregunta)->each(function ($reRespuesta) use ($respuestaEnc) {
                        $reRespuesta = needle($reRespuesta);
                        $res = RespuestaRePregunta::create([
                            'respuesta' => $reRespuesta->respuesta,
                            'codigo' => $reRespuesta->codigo,
                            'pregunta_vf_id' => $respuestaEnc->preguntavf_id,
                            'respuesta_enc_vf_id' => $respuestaEnc->id,
                        ]);
                        auditStore($res, 'Registrar', $res->id, $reRespuesta->respuesta, false);
                    });
                }
            });
            $solicitud->especialista_validador_id = auth()->user()->IdEmpleado;
            $solicitud->save();
            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            return response()->json($th, 500);
        }
        event(new SolicitudDonacionEvent($solicitud, 'cuestionario'));
        return response()->json(new BSSolicitudResource($solicitud));
    }

    public function edit(Request $request, Solicitud $solicitud)
    {

        collect($request->respuestasEntrevistador)->where('updated', true)->each(function ($item) {
            $item = needle($item);
            $respuestaEnc = Respuestaencvf::find($item->id);
            $respuestaEnc->respuesta = $item->respuesta;
            $respuestaEnc->respuestasRePregunta()->delete();
            if ($item->tiene_repregunta && $item->respuesta) {
                collect($item->respuestasRePregunta)->each(function ($reRespuesta) use ($respuestaEnc) {
                    $reRespuesta = needle($reRespuesta);
                    $re = RespuestaRePregunta::create([
                        'respuesta' => $reRespuesta->respuesta,
                        'codigo' => $reRespuesta->codigo,
                        'pregunta_vf_id' => $respuestaEnc->preguntavf_id,
                        'respuesta_enc_vf_id' => $respuestaEnc->id,
                    ]);
                });
            }
            $respuestaEnc->save();
        });

        event(new SolicitudDonacionEvent($solicitud, 'cuestionario','actualizo'));
        return response()->json(new BSSolicitudResource($solicitud));
    }
}
