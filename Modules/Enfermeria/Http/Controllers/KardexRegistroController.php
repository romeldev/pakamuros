<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\KardexRegistroResource;
use Modules\Enfermeria\Http\Requests\KardexRegistroRequest;
use Modules\Enfermeria\Models\KardexRegistro;

class KardexRegistroController extends Controller
{
    public function index(Request $request)
    {

    }

    public function store(KardexRegistroRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro = (new KardexRegistro())->saveData($request);
            // return new KardexRegistroResource($kardexRegistro);
            DB::connection()->commit();
            return new KardexRegistroResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(KardexRegistro $kardexRegistro)
    {

    }

    public function update(KardexRegistroRequest $request, KardexRegistro $kardexRegistro)
    {
        DB::connection()->beginTransaction();
        try {
            $kardexRegistro->saveData($request);
            // return new KardexRegistroResource($kardexRegistro);
            DB::connection()->commit();
            return new KardexRegistroResource($kardexRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(KardexRegistro $kardexRegistro)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $kardexRegistro->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
