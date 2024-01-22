<?php

namespace Modules\BancoSangre\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Http\Requests\ExamPreDonReq;
use Modules\BancoSangre\Http\Resources\ExamenPreDonacionShowResource;
use Modules\BancoSangre\Models\ExamenPreDonacion;

class ExamenPreDonacionController extends Controller
{
    public function store(ExamPreDonReq $request)
    {
        DB::beginTransaction();
        try {
            $examenPreDonacion = ExamenPreDonacion::find($request->id) ?? new ExamenPreDonacion();
            $examenPreDonacion = $examenPreDonacion->storeOrUpdate($request->all());
            DB::commit();
            return response()->json(ExamenPreDonacionShowResource::make($examenPreDonacion));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(ExamPreDonReq $request, ExamenPreDonacion $examenPreDonacion)
    {
        $examenPreDonacion->storeOrUpdate($request->all());
        return response()->json(ExamenPreDonacionShowResource::make($examenPreDonacion));
    }

    public function show(ExamenPreDonacion $examenPreDonacion)
    {
        return response()->json(ExamenPreDonacionShowResource::make($examenPreDonacion));
    }
}
