<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\ConsultorioRequest;
use Modules\Common\Http\Resources\ConsultorioResource;
use Modules\Common\Http\Resources\ConsultorioShowResource;
use Modules\Common\Models\Consultorio;

class ConsultorioController extends Controller
{
    public function index(Request $request)
    {
        $data = Consultorio::query()
            ->with(['Servicio', 'TipoServicio'])
            ->when($request->BuscarTexto, function ($query) use($request) {
                $query->where('Nombre', 'like', "%{$request->BuscarTexto}%");
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return ConsultorioResource::collection($data);
    }

    public function store(ConsultorioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $consultorio = (new Consultorio())->saveData($request);
            return new ConsultorioResource($consultorio);
            DB::connection('sigh')->commit();
            return new ConsultorioResource($consultorio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ConsultorioRequest $request, Consultorio $consultorio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $consultorio->saveData($request);
            // return new ConsultorioResource($consultorio);
            DB::connection('sigh')->commit();
            return new ConsultorioResource($consultorio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Consultorio $consultorio)
    {
        return new ConsultorioShowResource($consultorio);
    }

    public function destroy(Request $request, Consultorio $consultorio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $consultorio->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
