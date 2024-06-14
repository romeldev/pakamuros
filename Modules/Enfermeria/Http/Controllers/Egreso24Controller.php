<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Http\Resources\Egreso24Resource;
use Modules\Enfermeria\Http\Requests\Egreso24Request;
use Modules\Enfermeria\Models\Egreso24;

class Egreso24Controller extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Egreso24::where('IdAtencion', $request->IdAtencion)
            ->with(['Responsable'])
            ->orderBy('FechaRegistro', 'desc')
            ->get();

        return Egreso24Resource::collection($data);
    }

    public function store(Egreso24Request $request)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital = (new Egreso24())->saveData($request);
            // return new Egreso24Resource($signoVital);
            DB::connection()->commit();
            return new Egreso24Resource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Egreso24 $signoVital)
    {
        return new Egreso24Resource($signoVital);
    }

    public function update(Egreso24Request $request, Egreso24 $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital->saveData($request);
            // return new Egreso24Resource($signoVital);
            DB::connection()->commit();
            return new Egreso24Resource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Egreso24 $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $signoVital->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
