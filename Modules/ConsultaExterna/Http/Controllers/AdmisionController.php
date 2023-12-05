<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Resources\AdmisionResource;
use Modules\ConsultaExterna\Http\Requests\AdmisionRequest;
use Modules\ConsultaExterna\Models\Admision;

class AdmisionController extends Controller
{
    public function store(AdmisionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $admision = (new Admision())->saveAdmision($request);
            // return new AdmisionResource($admision);
            DB::connection('sigh')->commit();
            return new AdmisionResource($admision);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Admision $admision)
    {
        return new AdmisionResource($admision);
    }

    public function update(AdmisionRequest $request, Admision $admision)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $admision->saveAdmision($request);
            // return new AdmisionResource($admision);
            DB::connection('sigh')->commit();
            return new AdmisionResource($admision);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

}
