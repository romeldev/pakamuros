<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\ConsultorioRequest;
use Modules\Common\Http\Resources\ConsultorioResource;
use Modules\Common\Models\Consultorio;

class ConsultorioController extends Controller
{
    public function index(Request $request)
    {
        $data = Consultorio::query()

            ->with(['Servicio', 'PuntoCarga'])
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->when($request->Nombre, function($q, $value){
                $q->where("Nombre", "like", "%{$value}%");
            })
            ->when($request->IdTipoServicio, function($q, $value){
                $q->where("IdTipoServicio", $value);
            })
            ->when($request->Servicio, function($q, $value) {
                $q->whereHas('servicio', function($query) use ($value) {
                    $query->where('IdServicio', $value);  // Filtra por el IdServicio
                });
            })
            ->when($request->Activo === '1', function ($q) {
                $q->where('Activo', true); // Filtrar registros activos
            })
            ->when($request->Activo === '0', function ($q) {
                $q->where('Activo', false); // Filtrar registros inactivos
            }) 
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        //dd($data->toSql());
        return ConsultorioResource::collection($data);
    }

    public function store(ConsultorioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $consultorio = (new Consultorio())->saveData($request);
            // return new ConsultorioResource($consultorio);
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
        return new ConsultorioResource($consultorio);
    }

    public function destroy(Consultorio $consultorio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $consultorio->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
