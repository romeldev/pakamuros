<?php

namespace Modules\Topico\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Topico\Http\Requests\ProcedimientoTopicoRequest;
use Modules\Topico\Http\Resources\ProcedimientoTopicoResource;
use Modules\Topico\Models\ProcedimientoTopico;

class ProcedimientoTopicoController extends Controller
{   
    public function index(Request $request)
    {
        $data = ProcedimientoTopico::query()
            // ->where('Estado', 0)
            ->when($request->IdTopicoProcedimiento, function ($query) use ($request) {
                return $query->where('IdTopicoProcedimiento', $request->IdTopicoProcedimiento);
            })
            ->when(!$request->IdTopicoProcedimiento && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return ProcedimientoTopicoResource::collection($data);
    }
    public function store(ProcedimientoTopicoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $topicoprocedimiento = (new ProcedimientoTopico())->saveData($request);
            // return new ProcedimientoTopicoResource($topicoprocedimiento);
            DB::connection('sigh')->commit();
            return new ProcedimientoTopicoResource($topicoprocedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ProcedimientoTopicoRequest $request, ProcedimientoTopico $topicoprocedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $topicoprocedimiento->saveData($request);
            // return new ProcedimientoTopicoResource($topicoprocedimiento);
            DB::connection('sigh')->commit();
            return new ProcedimientoTopicoResource($topicoprocedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function show(ProcedimientoTopico $topicoprocedimiento)
    {
        return new ProcedimientoTopicoResource($topicoprocedimiento);
    }

    public function destroy(ProcedimientoTopico $topicoprocedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $topicoprocedimiento->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
