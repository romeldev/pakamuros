<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BancoSangre\Http\Requests\ExamFisReq;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\ExamenFisico;
use Modules\BancoSangre\Models\Solicitud;

class ExamenFisicoController extends Controller
{
    public function store(ExamFisReq $request)
    {
        $solicitud = Solicitud::findOrFail($request->solicitud_id);
        $examenFisico = new ExamenFisico($request->all());
        $examenFisico->save();
        //$solicitud->examenFisico()->hasOne($examenFisico);
        $solicitud->estadoexamenfisico_id = $request->estadoexamenfisico_id;
        $solicitud->save();
        $examenFisico->append('estadoexamenfisico_id');
        //$examenFisico->solicitud_id = $request->solicitud_id;
        //$examenFisico->especialista_id = $request->especialista_id;
        //$examenFisico->save();
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(ExamFisReq $request,ExamenFisico $examen)
    {
        $examen->peso = $request->peso;
        $examen->talla = $request->talla;
        $examen->presion_diastolica = $request->presion_diastolica;
        $examen->presion_sistolica = $request->presion_sistolica;
        $examen->frec_cardiaca = $request->frec_cardiaca;
        $examen->temperatura = $request->temperatura;
        $examen->acces_venoso_id = $request->acces_venoso_id;
        $examen->observacion = $request->observacion;
        $examen->solicitud->estadoexamenfisico_id = $request->estadoexamenfisico_id;
        $examen->solicitud->save();
        $examen->save();

        $examen->append('estadoexamenfisico_id');

        return response()->json(new BSSolicitudResource($examen->solicitud));
    }
}
