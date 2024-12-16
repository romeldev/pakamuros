<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EgresoRequest;
use Modules\Emergencia\Http\Resources\EgresoResource;
use Modules\Emergencia\Http\Requests\EgresoDeleteRequest;
use Modules\Emergencia\Models\Egreso;

class EgresoController extends Controller
{
    public function store(EgresoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $egreso = Egreso::find($request->IdAtencion);
            $egreso->saveData($request);
            // return new EgresoResource($egreso);
            DB::connection('sigh')->commit();
            return new EgresoResource($egreso);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show($IdAtencion)
    {
        $egreso = Egreso::find($IdAtencion);
        if(!$egreso) {
            $egreso = Egreso::create([
                'IdAtencion' => $IdAtencion,
                'Pronostico' => null,
                'RecomendacionesyTratamiento' => null,
                'EnfermedadActual' => null,
                'NroActaDef' => null,
                'ProcQuirurgicos' => null,
                'Tratamientos' => null,
            ]);
        }
        return new EgresoResource($egreso);
    }

    public function destroy(Egreso $egreso)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $egreso->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
