<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoEmpleadoRequest;
use Modules\Common\Http\Resources\TipoEmpleadoResource;
use Modules\Common\Models\TipoEmpleado;

class TipoEmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $data = TipoEmpleado::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->when($request->Estado === '1', function ($q) {
                $q->where('Estado', true); // Filtrar registros activos
            })
            ->when($request->Estado === '0', function ($q) {
                $q->where('Estado', false); // Filtrar registros inactivos
            })

            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return TipoEmpleadoResource::collection($data);
    }

    public function store(TipoEmpleadoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipoEmpleado = (new TipoEmpleado())->saveData($request);
            // return new TipoEmpleadoResource($tipoEmpleado);
            DB::connection('sigh')->commit();
            return new TipoEmpleadoResource($tipoEmpleado);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoEmpleadoRequest $request, TipoEmpleado $tipoEmpleado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipoEmpleado->saveData($request);
            // return new TipoEmpleadoResource($tipoEmpleado);
            DB::connection('sigh')->commit();
            return new TipoEmpleadoResource($tipoEmpleado);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TipoEmpleado $tipoEmpleado)
    {
        return new TipoEmpleadoResource($tipoEmpleado);
    }

    public function destroy(TipoEmpleado $tipoEmpleado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $tipoEmpleado->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
