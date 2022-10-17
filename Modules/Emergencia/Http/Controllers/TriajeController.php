<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\TriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;

class TriajeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tipo_servicio_id' => 'required'
        ]);

        $itemsPerPage = $request->itemsPerPage?? -1;

        $query = Triaje::where('tipo_servicio_id');

        $data = $query->pagiante($itemsPerPage);

        return TriajeResource::collection($data);
    }

    public function store(TriajeRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $triaje = new TriajeAdmin();
            $triaje->saveData($request);
            // return new TriajeResource($triaje);
            DB::connection('sigh')->commit();
            return new TriajeResource($triaje);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Triaje $triaje)
    {
        return new TriajeResource($triaje);
    }

    public function update(TriajeRequest $request, $id)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(TriajeAdmin $triaje)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $triaje->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
