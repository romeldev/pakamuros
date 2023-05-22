<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BancoSangre\Http\Resources\BSPostulanteResource;
use Modules\BancoSangre\Models\Postulante;

class PostulanteController extends Controller
{
    public function showByPacienteId($postulanteId)
    {
        $postulante = Postulante::find($postulanteId);
        $postulante = isset($postulante) ? new BSPostulanteResource($postulante) : $postulante;
        return response()->json($postulante);
    }
}
