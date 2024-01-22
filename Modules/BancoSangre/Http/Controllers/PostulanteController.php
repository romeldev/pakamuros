<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Http\Requests\PostulanteReq;
use Modules\BancoSangre\Http\Resources\BSPostulanteResource;
use Modules\BancoSangre\Http\Resources\PostulanteShowResource;
use Modules\BancoSangre\Models\Postulante;

class PostulanteController extends Controller
{
    public function showByPacienteId($postulanteId)
    {
        $postulante = Postulante::find($postulanteId);
        $postulante = isset($postulante) ? new BSPostulanteResource($postulante) : $postulante;
        return response()->json($postulante);
    }

    public function store(PostulanteReq $request)
    {
        DB::beginTransaction();
        try {
            $postulante = Postulante::find($request->id) ?? new Postulante();
            $postulante = $postulante->storeOrUpdate($request->all());
            DB::commit();
            return response()->json(PostulanteShowResource::make($postulante));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(Request $request, Postulante $postulante)
    {
        $postulante->storeOrUpdate($request->all());
        return response()->json(PostulanteShowResource::make($postulante));
    }

    public function show(Postulante $postulante)
    {
        return response()->json(PostulanteShowResource::make($postulante));
    }
}
