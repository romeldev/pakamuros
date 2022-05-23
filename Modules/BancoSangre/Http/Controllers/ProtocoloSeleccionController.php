<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Models\ExamenFisico;
use Modules\BancoSangre\Models\Respuestaencvf;
use Modules\BancoSangre\Models\RespuestaRePregunta;
use Modules\BancoSangre\Models\Solicitud;

class ProtocoloSeleccionController extends Controller
{
    public function store(Request $request)
    {
        $solicitud_id = $request->id;
        $solicitud = Solicitud::find($solicitud_id);
        DB::beginTransaction();
        collect($request->respuestasExaminador)->each(function ($item) use ($solicitud_id) {
            $item = needle($item);
            $respuestaEnc = Respuestaencvf::create([
                'preguntavf_id' => $item->id,
                'solicitud_id' => $solicitud_id,
                'especialista_entrev_id' => auth()->user()->IdEmpleado,
                'especialista_validador_id' => auth()->user()->IdEmpleado,
                'respuestavf_id' => null,
                'respuesta' => $item->respuesta,
            ]);
            if ($item->tiene_repregunta) {
                collect($item->respuestasRePregunta)->each(function ($reRespuesta) use ($respuestaEnc) {
                    $reRespuesta = needle($reRespuesta);
                    RespuestaRePregunta::create([
                        'respuesta' => $reRespuesta->respuesta,
                        'codigo' => $reRespuesta->codigo,
                        'pregunta_vf_id' => $respuestaEnc->preguntavf_id,
                        'respuestas_enc_vf_id' => $respuestaEnc->id,
                    ]);
                });
            }
        });
        DB::commit();
        try {
        } catch (\Exception $th) {
            return response()->json($th, 500);
        }
        return response()->json($solicitud);
    }
    public function edit(Request $request, Solicitud $solicitud)
    {

        dd($request,$solicitud);

        return response()->json($examen);
    }
}
