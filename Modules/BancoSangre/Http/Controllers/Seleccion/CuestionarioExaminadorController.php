<?php

namespace Modules\BancoSangre\Http\Controllers\Seleccion;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Resources\Seleccion\SolicitudRespuestasShowResource;
use Modules\BancoSangre\Models\Respuestaencvf;
use Modules\BancoSangre\Models\RespuestaRePregunta;
use Modules\BancoSangre\Models\Solicitud;

class CuestionarioExaminadorController extends Controller
{
    public function store(Request $request)
    {
        $solicitud = Solicitud::find($request->SolicitudId);
        return $this->storeOrUpdate($request, $solicitud);
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        return $this->storeOrUpdate($request, $solicitud);
    }

    public function show(Solicitud $solicitud)
    {
        return response()->json(SolicitudRespuestasShowResource::make($solicitud));
    }

    private function storeOrUpdate(Request $request, Solicitud $solicitud)
    {
        DB::beginTransaction();
        try {

            $respActuales = $solicitud->respuestasExaminador;
            $respuestas = collect($request->Respuestas);
            foreach ($respuestas as $key => $resp) {
                $resp = needle($resp);
                $respuestaEnc = $respActuales->where('preguntavf_id', $resp->preguntavf_id)->where('solicitud_id', $request->SolicitudId)->first();
                if ($respuestaEnc) {
                    $respuestaEnc->respuesta = $resp->respuesta;
                    $respuestaEnc->respuestasRePregunta()->delete();
                } else {
                    $respuestaEnc = new Respuestaencvf([
                        'preguntavf_id' => $resp->preguntavf_id,
                        'solicitud_id' => $request->SolicitudId,
                        'respuestavf_id' => null,
                        'respuesta' => $resp->respuesta,
                    ]);
                }
                $isNew = !$respuestaEnc->id;
                $respuestaEnc->save();
                auditStore($respuestaEnc, $isNew ? 'REGISTRO': 'ACTUALIZO', $respuestaEnc->id, $respuestaEnc->respuesta, false);

                if (!($resp->tiene_repregunta && $resp->respuesta)) continue;
                foreach ($resp->respuestasRePregunta as $key => $reRespuesta) {
                    $reRespuesta = needle($reRespuesta);
                    $res = RespuestaRePregunta::create([
                        'respuesta' => $reRespuesta->respuesta,
                        'codigo' => $reRespuesta->codigo,
                        'pregunta_vf_id' => $respuestaEnc->preguntavf_id,
                        'respuesta_enc_vf_id' => $respuestaEnc->id,
                    ]);
                }
            }
            $solicitud->especialista_validador_id = auth()->user()->IdEmpleado;
            $solicitud->save();
            DB::commit();
            event(new SolicitudDonacionEvent($solicitud, 'cuestionario','actualizo'));
            return response()->json(SolicitudRespuestasShowResource::make($solicitud));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }
}
