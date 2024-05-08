<?php

namespace Modules\His\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\His\Http\Requests\OtraActividadRequest;
use Modules\His\Http\Resources\OtraActividadResource;
use Modules\His\Models\OtraActividad;

class OtraActividadController extends Controller
{

    public function index(Request $request)
    {   
        $data = OtraActividad::where('IdAtencion',$request->IdAtencion)
                                ->get();
        return OtraActividadResource::collection($data);
    }

    public function store(OtraActividadRequest $request)
    {   
        DB::beginTransaction();
        try {
            $data = (new OtraActividad())->saveData($request);
            DB::commit();
            return new OtraActividadResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
        
    }

    public function update(OtraActividadRequest $request ,OtraActividad $otraActividad)
    {
        DB::beginTransaction();
        try {
            $data = $otraActividad->saveData($request);
            DB::commit();
            return new OtraActividadResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e,500);
        }
    }

    public function destroy(OtraActividad $otraActividad)
    {   

        DB::beginTransaction();
        try {
            $deleted = $otraActividad->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
