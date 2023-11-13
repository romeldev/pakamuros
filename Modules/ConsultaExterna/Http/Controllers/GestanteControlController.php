<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\GestanteControlRequest;
use Modules\ConsultaExterna\Http\Resources\GestanteControlResource;
use Modules\ConsultaExterna\Models\GestanteControl;

class GestanteControlController extends Controller
{
    public function update(GestanteControlRequest $request, GestanteControl $gestanteControl)
    {
        DB::beginTransaction();
        try {
            $gestanteControl->saveData($request);
            // return new GestanteControlResource($gestanteControl);
            DB::commit();
            return new GestanteControlResource($gestanteControl);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
