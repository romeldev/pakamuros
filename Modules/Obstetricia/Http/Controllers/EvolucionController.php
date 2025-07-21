<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Http\Resources\EvolucionResource;
use Modules\Enfermeria\Http\Requests\EvolucionRequest;
use Modules\Enfermeria\Models\Evolucion;

class EvolucionController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Evolucion::where('IdAtencion', $request->IdAtencion)
            ->with([
                'Empleado',
                'Estancia.Servicio',
                'Diagnosticos.NandaClase.NandaDominio',
                'Resultados.NocClase.NocDominio',
                'Intervenciones.NicClase.NicCampo',
            ])
            ->orderBy('Fecha', 'desc')
            ->get();

        return EvolucionResource::collection($data);
    }

    public function store(EvolucionRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $evolucion = (new Evolucion())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::connection()->commit();
            return new EvolucionResource($evolucion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Evolucion $evolucion)
    {
        return new EvolucionResource($evolucion);
    }

    public function update(EvolucionRequest $request, Evolucion $evolucion)
    {
        DB::connection()->beginTransaction();
        try {
            $evolucion->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::connection()->commit();
            return new EvolucionResource($evolucion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Evolucion $evolucion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $evolucion->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
