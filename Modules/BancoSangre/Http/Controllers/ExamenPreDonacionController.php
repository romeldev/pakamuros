<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\BancoSangre\Http\Requests\ExamPreDonReq;
use Modules\BancoSangre\Http\Resources\BSSolicitudResource;
use Modules\BancoSangre\Models\ExamenPreDonacion;
use Modules\BancoSangre\Models\Solicitud;

class ExamenPreDonacionController extends Controller
{
    public function store(ExamPreDonReq $request)
    {
        $examenPreDon = new ExamenPreDonacion($request->all());
        $examenPreDon->save();
        auditStore($examenPreDon, 'Registrar', $examenPreDon->id, null, false);
        $solicitud = Solicitud::findOrFail($request->solicitud_id);
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(ExamPreDonReq $request, ExamenPreDonacion $examen)
    {
        $callback = function ($field) use ($examen, $request) {
            return !isset($examen->$field) && isset($request->$field);
        };

        if ($callback('tomo_prueba_id')) {
            $examen->tomo_prueba_id = $request->tomo_prueba_id;
        }
        if ($callback('valido_prueba_id')) {
            $examen->valido_prueba_id = $request->valido_prueba_id;
        }

        $examen->grupo_sanguineo = $request->grupo_sanguineo;
        $examen->factor_rh = $request->factor_rh;
        $examen->titulacion = $request->titulacion;
        $examen->score = $request->score;
        $examen->hemoglobina = $request->hemoglobina;
        $examen->hematocrito = $request->hematocrito;
        $examen->fenotipo_id = $request->fenotipo_id;
        $examen->solicitud->save();
        $examen->save();
        auditStore($examen, 'Editar', $examen->id, null, false);

        return response()->json(new BSSolicitudResource($examen->solicitud));
    }
}
