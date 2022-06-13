<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\ExamenFisico;
use Modules\BancoSangre\Models\Respuestaencvf;
use Modules\BancoSangre\Models\RespuestaRePregunta;
use Modules\BancoSangre\Models\Solicitud;

class ProtocoloSeleccionController extends Controller
{
    public function store(Request $request)
    {
        $solicitud_id = $request->solicitud_id;
        $solicitud = Solicitud::find($solicitud_id);
        DB::beginTransaction();
        try {
            collect($request->respuestasExaminador)->each(function ($item) use ($solicitud_id) {
                $item = needle($item);
                $respuestaEnc = Respuestaencvf::create([
                    'preguntavf_id' => $item->id,
                    'solicitud_id' => $solicitud_id,
                    'respuestavf_id' => null,
                    'respuesta' => $item->respuesta,
                ]);
                if ($item->tiene_repregunta && $item->respuesta) {
                    collect($item->respuestasRePregunta)->each(function ($reRespuesta) use ($respuestaEnc) {
                        $reRespuesta = needle($reRespuesta);
                        RespuestaRePregunta::create([
                            'respuesta' => $reRespuesta->respuesta,
                            'codigo' => $reRespuesta->codigo,
                            'pregunta_vf_id' => $respuestaEnc->preguntavf_id,
                            'respuesta_enc_vf_id' => $respuestaEnc->id,
                        ]);
                    });
                }
            });
            $solicitud->especialista_entrev_id = auth()->user()->IdEmpleado;
            $solicitud->save();
        } catch (\Exception $th) {
            return response()->json($th, 500);
        }
        DB::commit();
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(Request $request, Solicitud $solicitud)
    {

        collect($request->respuestasExaminador)->where('updated', true)->each(function ($item) {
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

        return response()->json(new BSSolicitudResource($solicitud));
    }
}
