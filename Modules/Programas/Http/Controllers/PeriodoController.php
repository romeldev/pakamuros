<?php

namespace Modules\Programas\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Programas\Http\Requests\PeriodoRequest;
use Modules\Programas\Http\Resources\PeriodoResource;
use Modules\Programas\Models\Periodo;

class PeriodoController extends Controller
{
  
    public function store(PeriodoRequest $request)
    {
        DB::beginTransaction();
        try {
            $periodo = (new Periodo())->saveData($request);
            // return new PeriodoResource($periodo);
            DB::commit();
            return new PeriodoResource($periodo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
