<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\GestantePeriodoRequest;
use Modules\ConsultaExterna\Http\Resources\GestantePeriodoResource;
use Modules\ConsultaExterna\Http\Resources\GestantePeriodoShowResource;
use Modules\ConsultaExterna\Models\GestantePeriodo;

class GestantePeriodoController extends Controller
{
    public function show(GestantePeriodo $gestantePeriodo)
    {
        return new GestantePeriodoShowResource($gestantePeriodo);
    }

    public function update(GestantePeriodoRequest $request, GestantePeriodo $gestantePeriodo)
    {
        DB::beginTransaction();
        try {
            $gestantePeriodo->saveData($request);
            // return new GestantePeriodoResource($gestantePeriodo);
            DB::commit();
            return new GestantePeriodoResource($gestantePeriodo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
