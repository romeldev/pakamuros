<?php

namespace Modules\Interop\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Establecimiento;
use Modules\Interop\Http\Requests\InteropConfigPkcRequest;
use Modules\Interop\Http\Resources\InteropResource;
use Modules\Interop\Models\Interop;

class InteropController extends Controller
{
    public function test(Request $request)
    {
        $estab = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();

        return response()->json([
            'status' => true,
            'message' => 'Conexión exitosa al establecimiento de salud ' . $estab->Nombre.' ('.$estab->Codigo.')',
        ]);
    }

    public function saveConfigPkc(InteropConfigPkcRequest $request)
    {
        $interop = Interop::firstOrNew();

        DB::beginTransaction();
        try {
            $interop->saveConfigPkc($request);
            // return new InteropResource($interop);
            DB::commit();
            return new InteropResource($interop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function generateToken(Request $request)
    {
        $interop = Interop::firstOrNew();
        $res = $interop->generateToken();

        if($res['status']){
            $res['data'] = new InteropResource($interop);
        }

        return response()->json($res);
    }

    public function saveTokenEstab(Request $request)
    {
        $interop = Interop::firstOrNew();
        $interop->saveTokenEstab($request);
        return new InteropResource($interop);
    }
}
