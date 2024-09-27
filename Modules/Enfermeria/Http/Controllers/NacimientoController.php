<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\SIGH\Models\Common\AtencionNacimiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Resources\EvolucionResource;
use Modules\Enfermeria\Http\Requests\EvolucionRequest;
use Modules\Enfermeria\Http\Requests\NacimientoRequest;
use Modules\Enfermeria\Http\Resources\AtencionNacimientoResource;
use Modules\Enfermeria\Models\Evolucion;

class NacimientoController extends Controller
{
    public function index(Request $request)
    {
        //dd($request->all());
        $data = AtencionNacimiento::where('IdAtencion', $request->IdAtencion)
            ->with([
                'Sexo',
                'Condicion',
                'TipoDocumento',
            ])
            ->orderBy('NroOrdenHijo')
            ->get();

        return AtencionNacimientoResource::collection($data);
    }

    public function store(NacimientoRequest $request)
    {   //dd($request->all());
        DB::connection()->beginTransaction();
        try {
            $nacimiento = (new AtencionNacimiento())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::connection()->commit();
            return new AtencionNacimientoResource($nacimiento);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Evolucion $evolucion)
    {
        return new EvolucionResource($evolucion);
    }

    public function update(NacimientoRequest $request, AtencionNacimiento $nacimiento)
    {
        DB::connection()->beginTransaction();
        try {
            $nacimiento->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::connection()->commit();
            return new AtencionNacimientoResource($nacimiento);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AtencionNacimiento $nacimiento)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $nacimiento->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
