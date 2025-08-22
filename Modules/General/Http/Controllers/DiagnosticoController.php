<?php

namespace Modules\General\Http\Controllers;

use App\SIGH\Models\Common\Diagnostico;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\General\Http\Requests\DiagnosticoRequest;
use Modules\General\Http\Resources\DiagnosticoResource;
use Modules\General\Http\Resources\DiagnosticoShowResource;

class DiagnosticoController extends Controller
{
    public function index(Request $request)
    {
        $data = Diagnostico::query()
            ->when($request->BuscarTexto, function($q) use($request){
                $q->Where('CodigoCIE10', 'like', '%'.$request->BuscarTexto.'%')
                    ->orWhere('Descripcion', 'like', '%'.$request->BuscarTexto.'%');
            })
            ->when($request->esActivo === '1', function ($q) {
                $q->where('EsActivo', true); // Activos
            })
            ->when($request->esActivo === '0', function ($q) {
                $q->where('EsActivo', false); // Inactivos
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return DiagnosticoResource::collection($data);
    }

    public function store(DiagnosticoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $diagnostico = (new Diagnostico())->saveData($request);
            // return new DiagnosticoResource($diagnostico);
            DB::connection('sigh')->commit();
            return new DiagnosticoResource($diagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(DiagnosticoRequest $request, Diagnostico $diagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $diagnostico->saveData($request);
            // return new DiagnosticoResource($diagnostico);
            DB::connection('sigh')->commit();
            return new DiagnosticoResource($diagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Diagnostico $diagnostico)
    {
        return new DiagnosticoResource($diagnostico);
    }

    public function destroy(Diagnostico $diagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $diagnostico->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
