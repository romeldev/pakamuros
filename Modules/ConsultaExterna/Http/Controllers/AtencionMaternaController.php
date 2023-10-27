<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\AtencionMaternaRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionMaternaResource;
use Modules\ConsultaExterna\Models\AtencionMaterna;

class AtencionMaternaController extends Controller
{
    public function store(AtencionMaternaRequest $request)
    {
        $atencion = Atencion::find($request->IdAtencion);

        $atencionMaterna = AtencionMaterna::class;
        $atencionMaterno = $atencion->atencionMaterna;

        DB::connection('sigh')->beginTransaction();
        try {
            $atencionMaterna = $atencion->saveData($request);
            // return new AtencionMaternaResource($atencionMaterna);
            DB::connection('sigh')->commit();
            return new AtencionMaternaResource($atencionMaterna);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionMaternaRequest $request, AtencionMaterna $atencionMaterna)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionMaterna->saveData($request);
            // return new AtencionMaternaResource($atencionMaterna);
            DB::connection('sigh')->commit();
            return new AtencionMaternaResource($atencionMaterna);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AtencionMaterna $atencionMaterna)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $atencionMaterna->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
