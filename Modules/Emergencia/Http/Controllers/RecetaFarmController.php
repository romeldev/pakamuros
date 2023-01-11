<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Resources\RecetaFarmResource;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\RecetaFarmRequest;

class RecetaFarmController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'SecuenciaEstancia' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $atencion = Atencion::find($request->IdAtencion);

        $data = RecetaFarm::with([
            'detalles.diagnostico',
            'servicio',
            'medico',
            'estado',
        ])
        ->where('IdAtencion', $atencion->IdAtencion)
        // ->where('SecuenciaEstancia', $atencion->SecuenciaEstancia)
        ->orderBy('idReceta', 'desc')
        ->when($request->IdVisitaMedica, function($query) use($request){
            return $query->where('IdVisitaMedica', $request->IdVisitaMedica);
        }, function($query) {
            // return $query->whereNull('IdVisitaMedica');
        })
        ->get();

        return RecetaFarmResource::collection($data);
    }

    public function store(RecetaFarmRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $receta = (new RecetaFarm())->saveData($request);
            // return new RecetaFarmResource($receta);
            DB::connection('sigh')->commit();
            return new RecetaFarmResource($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RecetaFarmRequest $request, RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaFarm->saveData($request);
            // return new RecetaFarmResource($recetaFarm);
            DB::connection('sigh')->commit();
            return new RecetaFarmResource($recetaFarm);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(RecetaFarm $recetaFarm)
    {
        return new RecetaFarmResource($recetaFarm);
    }

    public function destroy(RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaFarm->removeData();
            // return response()->json(['deleted' => true]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
