<?php

namespace Modules\SIS\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\SIS\Http\Requests\FuaAtencionRequest;
use Modules\SIS\Http\Resources\AtencionDatosFuaResource;
use Modules\SIS\Http\Resources\FuaAtencionResource;
use Modules\SIS\Models\FuaAtencion;

class FuaAtencionController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Fecha' => 'date',
        ]);

        $data = FuaAtencion::orderBy('idCuentaAtencion')->paginate($request->itemsPerPage?? 10);

        return FuaAtencionResource::collection($data);
    }

    public function store(FuaAtencionRequest $request)
    {
        DB::beginTransaction();
        try {
            $fuaAtencion = (new FuaAtencion())->saveData($request);
            return new FuaAtencionResource($fuaAtencion);
            DB::commit();
            return new FuaAtencionResource($fuaAtencion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(FuaAtencionRequest $request, FuaAtencion $fuaAtencion)
    {
        DB::beginTransaction();
        try {
            $fuaAtencion->saveData($request);
            // return new FuaAtencionResource($fuaAtencion);
            DB::commit();
            return new FuaAtencionResource($fuaAtencion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(FuaAtencion $fuaAtencion)
    {
        return new FuaAtencionResource($fuaAtencion);
    }

    public function destroy(FuaAtencion $fuaAtencion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $fuaAtencion->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function atencion($IdCuenta)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $IdCuenta)
        ->with([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'RecetasDetallesFarm.Item',
            'RecetasDetallesFarm.Diagnostico',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
            'RecetasDetallesServ.Receta.PuntoCarga',
        ])
        ->first();

        return new AtencionDatosFuaResource($atencion);
    }
}
