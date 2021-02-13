<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\ExamenPlantilla;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CopiasController extends Controller
{
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            /**
             * Operacion
             */

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th];
        }
        /**
         * Repuesta final
         */

        try {
            DB::beginTransaction();
            $examenPlantilla = ExamenPlantilla::create([
                'Descripcion' => $request['Descripcion'],
            ]);

            Auditoria::Registrar($request->IdEmpleado, 'ExamenPlantillas', 'Registrar', $examenPlantilla->IdExamenPlantilla);

            DB::commit();
        } catch(Exception $e) {
            DB::rollback();
            return ['status' => $e->getStatusCode(), 'message' => $e->getMessage()];
        }
    }
}
