<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\SIGH\Models\Common\AtencionNacimiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\NacimientoRequest;
use Modules\Enfermeria\Http\Resources\AtencionNacimientoResource;

class NacimientoController extends Controller
{
    public function index(Request $request)
    {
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
    {
        DB::connection()->beginTransaction();
        try {
            $nacimiento = (new AtencionNacimiento())->saveData($request);
            DB::connection()->commit();
            return new AtencionNacimientoResource($nacimiento);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(AtencionNacimiento $nacimiento)
    {
        
    }

    public function update(NacimientoRequest $request, AtencionNacimiento $nacimiento)
    {
        DB::connection()->beginTransaction();
        try {
            $nacimiento->saveData($request);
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
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
