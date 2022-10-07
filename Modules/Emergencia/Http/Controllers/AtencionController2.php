<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHNegocios\AtencionEmergencia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AtencionRequest;
use Modules\Emergencia\Http\Resources\AtencionResource;

class AtencionController2 extends Controller
{
    public function index(Request $request)
    {
        $data = Atencion::all();
        return AtencionResource::collection($data);
    }

    public function store(AtencionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = new AtencionEmergencia();
            $atencion->registrar($request);
            return response()->json('Datos Guardados!');
            DB::connection('sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            
            return response()->json('Datos Guardados!');
            DB::connection('sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Atencion $atencion)
    {
        $data = new AtencionResource($atencion);
        return $data;
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }
}
