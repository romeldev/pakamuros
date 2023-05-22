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
        $solicitud = Solicitud::findOrFail($request->solicitud_id);
        return response()->json(new BSSolicitudResource($solicitud));
    }
    public function edit(ExamPreDonReq $request,ExamenPreDonacion $examen)
    {
        $examen->gruposanguineo_id = $request->gruposanguineo_id;
        $examen->titulacion = $request->titulacion;
        $examen->score = $request->score;
        $examen->hemoglobina = $request->hemoglobina;
        $examen->hematocrito = $request->hematocrito;
        $examen->fenotipo_id = $request->fenotipo_id;
        $examen->solicitud->save();
        $examen->save();

        return response()->json(new BSSolicitudResource($examen->solicitud));
    }
}
