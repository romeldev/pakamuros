<?php

namespace Modules\Topico\Http\Controllers;

use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;
use Modules\Emergencia\Http\Resources\RecetaResource;
use Modules\Topico\Http\Requests\DiagnosticoTopicoRequest;
use Modules\Topico\Http\Resources\DiagnosticoTopicoResource;
use Modules\Topico\Models\DiagnosticoTopico;

class DiagnosticoTopicoController extends Controller
{   
    public function index(Request $request)
    {
        $data = DiagnosticoTopico::query()
            // ->where('Estado', 0)
            ->when($request->IdTopicoDiagnostico, function ($query) use ($request) {
                return $query->where('IdTopicoDiagnostico', $request->IdTopicoDiagnostico);
            })
            ->when(!$request->IdTopicoDiagnostico && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            // ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return DiagnosticoTopicoResource::collection($data);
    }
    public function store(DiagnosticoTopicoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $topicodiagnostico = (new DiagnosticoTopico())->saveData($request);
            // return new DiagnosticoTopicoResource($topicodiagnostico);
            DB::connection('sigh')->commit();
            return new DiagnosticoTopicoResource($topicodiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(DiagnosticoTopicoRequest $request, DiagnosticoTopico $topicodiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $topicodiagnostico->saveData($request);
            // return new DiagnosticoTopicoResource($topicodiagnostico);
            DB::connection('sigh')->commit();
            return new DiagnosticoTopicoResource($topicodiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function show(DiagnosticoTopico $topicodiagnostico)
    {
        return new DiagnosticoTopicoResource($topicodiagnostico);
    }
    public function destroy(DiagnosticoTopico $topicodiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $topicodiagnostico->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSubClasificacion(Request $request, DiagnosticoTopico $topicodiagnostico)
    {
        $topicodiagnostico->update([
            'IdSubclasificacionDx' => $request->IdSubClasificacionDx
        ]);
        return new DiagnosticoTopicoResource($topicodiagnostico);
    }

    public function buscarReceta(Request $request){

        $numeroReceta = $request->input('IdReceta');
    
        // Buscar en ambos modelos
        $recetaFarm = RecetaFarm::where('idReceta', $numeroReceta)->get();
        $recetaServ = RecetaServ::where('idReceta', $numeroReceta)->get();

        // Combinar resultados
        $resultadosCombinados = $recetaFarm->merge($recetaServ);

        if ($resultadosCombinados->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontraron recetas con ese número',
                'data' => null
            ], 404);
        }

        // Transformar según el tipo de receta
        $recetasTransformadas = $resultadosCombinados->map(function ($receta) {
            if ($receta instanceof RecetaFarm) {
                return new RecetaFarmResource($receta);
            } else {
                return new RecetaServResource($receta);
            }
        });

        return response()->json([
            'success' => true,
            'data' => $recetasTransformadas
        ]);
    }
}
