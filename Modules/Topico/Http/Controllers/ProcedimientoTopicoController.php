<?php

namespace Modules\Topico\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\AtencionProcedimientoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\Topico\Http\Requests\ProcedimientoTopicoRequest;
use Modules\Topico\Http\Resources\ProcedimientoTopicoResource;
use Modules\Topico\Models\ProcedimientoTopico;

class ProcedimientoTopicoController extends Controller
{   
    public function index(Request $request)
    {
        $data = AtencionProcedimiento::query()
            // ->where('Estado', 0)
            ->when($request->IdAtencionProcedimiento, function ($query) use ($request) {
                return $query->where('IdAtencionProcedimiento', $request->IdAtencionProcedimiento);
            })
            ->when(!$request->IdAtencionProcedimiento && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AtencionProcedimientoResource::collection($data);
    }
    public function store(AtencionProcedimientoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionProcedimiento = (new AtencionProcedimiento())->saveData($request);
            // return new AtencionProcedimientoResource($atencionProcedimiento);
            DB::connection('sigh')->commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionProcedimientoRequest $request, AtencionProcedimiento $atencionProcedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionProcedimiento->saveData($request);
            // return new AtencionProcedimientoResource($atencionProcedimiento);
            DB::connection('sigh')->commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function show(AtencionProcedimiento $atencionProcedimiento)
    {
        return new AtencionProcedimientoResource($atencionProcedimiento);
    }

    public function destroy(AtencionProcedimiento $atencionProcedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $atencionProcedimiento->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
