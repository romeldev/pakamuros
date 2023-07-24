<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\ExamFisReq;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\ExamenFisico;
use Modules\BancoSangre\Models\Solicitud;

class ExamenFisicoController extends Controller
{
    public function store(ExamFisReq $request)
    {
        $solicitud = Solicitud::findOrFail($request->solicitud_id);
        $examenFisico = $solicitud->examenFisico;
        if ($examenFisico) {
            $examenFisico->fill($request->all());
        } else {
            $examenFisico = new ExamenFisico($request->all());
        }
        $examenFisico->save();
        $solicitud->estadoexamenfisico_id = $request->estadoexamenfisico_id;
        $solicitud->save();
        $examenFisico->append('estadoexamenfisico_id');
        auditStore($examenFisico, 'Registrar', $examenFisico->id, null, false);
        event(new SolicitudDonacionEvent($solicitud, 'examen-fisico'));
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(ExamFisReq $request, ExamenFisico $examen)
    {
        if (!$examen->especialista_id) {
            $examen->especialista_id = $request->especialista_id;
        }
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
        auditStore($examen, 'Editar', $examen->id, null, false);

        $examen->append('estadoexamenfisico_id');
        event(new SolicitudDonacionEvent($examen->solicitud, 'examen-fisico','actualizo'));
        return response()->json(new BSSolicitudResource($examen->solicitud));
    }
}
