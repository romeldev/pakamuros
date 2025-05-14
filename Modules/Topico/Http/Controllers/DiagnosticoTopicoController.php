<?php

namespace Modules\Topico\Http\Controllers;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaServResource;
use Modules\ConsultaExterna\Http\Requests\AtencionDiagnosticoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;
use Modules\Emergencia\Http\Resources\RecetaResource;
use Modules\Topico\Http\Requests\DiagnosticoTopicoRequest;
use Modules\Topico\Http\Resources\DiagnosticoTopicoResource;
use Modules\Topico\Models\DiagnosticoTopico;

class DiagnosticoTopicoController extends Controller
{   
    public function index(Request $request)
    {
        $data = AtencionDiagnostico::query()
            // ->where('Estado', 0)
            ->when($request->IdAtencionDiagnostico, function ($query) use ($request) {
                return $query->where('IdAtencionDiagnostico', $request->IdAtencionDiagnostico);
            })
            ->when(!$request->IdAtencionDiagnostico && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            // ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AtencionDiagnosticoResource::collection($data);
    }
    // public function store(DiagnosticoTopicoRequest $request)
    // {   
    //     DB::connection('sigh')->beginTransaction();
    //     try {
    //         $atencionDiagnostico = (new DiagnosticoTopico())->saveData($request);
    //         // return new DiagnosticoTopicoResource($atencionDiagnostico);
    //         DB::connection('sigh')->commit();
    //         return new DiagnosticoTopicoResource($atencionDiagnostico);
    //     } catch (\Exception $e) {
    //         DB::connection('sigh')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function store(AtencionDiagnosticoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionDiagnostico = (new AtencionDiagnostico())->saveData($request);
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::connection('sigh')->commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionDiagnosticoRequest $request, AtencionDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionDiagnostico->saveData($request);
            // return new AtencionDiagnosticoResource($atencionDiagnostico);
            DB::connection('sigh')->commit();
            return new AtencionDiagnosticoResource($atencionDiagnostico);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function show(AtencionDiagnostico $atencionDiagnostico)
    {
        return new AtencionDiagnosticoResource($atencionDiagnostico);
    }
    public function destroy(AtencionDiagnostico $atencionDiagnostico)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $atencionDiagnostico->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSubClasificacion(Request $request, AtencionDiagnostico $atencionDiagnostico)
    {
        $atencionDiagnostico->update([
            'IdSubclasificacionDx' => $request->IdSubClasificacionDx
        ]);
        return new AtencionDiagnosticoResource($atencionDiagnostico);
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
