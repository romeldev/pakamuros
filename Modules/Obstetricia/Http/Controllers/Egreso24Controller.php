<?php

namespace Modules\Obstetricia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Obstetricia\Http\Resources\Egreso24Resource;
use Modules\Obstetricia\Http\Requests\Egreso24Request;
use Modules\Obstetricia\Models\Egreso24;

class Egreso24Controller extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Egreso24::whereIn('IdAtencion', [$request->IdAtencion,$request->IdEmerHosp])
            ->with(['Responsable', 'Detalles.Parametro'])
            ->orderBy('FechaRegistro', 'desc')
            ->get();

        return Egreso24Resource::collection($data);
    }

    public function store(Egreso24Request $request)
    {
        DB::connection()->beginTransaction();
        try {
            $egreso24 = (new Egreso24())->saveData($request);
            // return new Egreso24Resource($egreso24);
            DB::connection()->commit();
            return new Egreso24Resource($egreso24);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Egreso24 $egreso24)
    {
        return new Egreso24Resource($egreso24);
    }

    public function update(Egreso24Request $request, Egreso24 $egreso24)
    {
        DB::connection()->beginTransaction();
        try {
            $egreso24->saveData($request);
            // return new Egreso24Resource($egreso24);
            DB::connection()->commit();
            return new Egreso24Resource($egreso24);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Egreso24 $egreso24)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $egreso24->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
