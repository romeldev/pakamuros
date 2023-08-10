<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\SISPRO\Http\Requests\PaqueteRequest;
use Modules\SISPRO\Http\Resources\PaqueteResource;
use Modules\SISPRO\Models\Paquete;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $data = Paquete::query()
            ->with(['Resumen', 'EstadoEnvio'])
            ->orderBy('Nombre', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return PaqueteResource::collection($data);
    }

    public function store(PaqueteRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = (new Paquete())->saveData($request);
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(PaqueteRequest $request, Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete->saveData($request);
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Paquete $paquete )
    {
        return new PaqueteShowResource($paquete);
    }

    public function destroy(Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $deleted = $paquete->deleteData();
            return response()->json(['data' => $deleted]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
