<?php

namespace Modules\Rehabilitacion\Http\Controllers;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Paciente;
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
use Modules\Topico\Http\Resources\PacienteRecetasResource;
use Modules\Topico\Models\DiagnosticoTopico;

class DiagnosticoTerapiaController extends Controller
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

    public function buscarReceta(Request $request) {
        $busqueda = $request->input('IdReceta');
        // $yearActual = date('Y'); // Obtener el año actual
        
        if (empty($busqueda)) {
            return response()->json([
                'success' => false,
                'message' => 'Debe proporcionar un número de receta o DNI',
                'data' => null
            ], 400);
        }
        // Obtener fechas para el filtro de 2 meses
        $mesActual = now();
        $mesAnterior = now()->subMonth();
        // PRIMERO: Buscar como DNI (NroDocumento) del paciente
        $paciente = Paciente::where('NroDocumento', $busqueda)->first();
        
        if ($paciente) {
            // Cargar recetas con relaciones necesarias
            $recetas = collect();
            
            // Cargar recetas de farmacia con relaciones del año actual
            foreach ($paciente->atenciones as $atencion) {
                $recetas = $recetas->merge(
                    $atencion->recetasFarm()
                        ->with(['detalles.item', 'detalles.diagnostico'])
                        ->where(function($query) use ($mesActual, $mesAnterior) {
                        $query->whereMonth('FechaReceta', $mesActual->month)
                              ->orWhereMonth('FechaReceta', $mesAnterior->month);
                    })
                    ->whereYear('FechaReceta', $mesActual->year)
                        ->get()
                );
                // $recetas = $recetas->merge(
                //     $atencion->recetasServ()
                //         ->with(['detalles.item', 'detalles.diagnostico'])
                //         ->where(function($query) use ($mesActual, $mesAnterior) {
                //     $query->whereMonth('FechaReceta', $mesActual->month)
                //           ->orWhereMonth('FechaReceta', $mesAnterior->month);
                // })
                // ->whereYear('FechaReceta', $mesActual->year)
                //         ->get()
                // ); COMENTADO PARA QUE SOLO BUSQUE RECETAS DE FARMACIA POR DNI
            }

            if ($recetas->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El paciente no tiene recetas registradas en el año actual',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => PacienteRecetasResource::collection($recetas)
            ]);
        }

        // SEGUNDO: Si no encontró por DNI, buscar como número de receta del año actual
        $recetaFarm = RecetaFarm::with(['detalles.item', 'detalles.diagnostico'])
                    ->where('idReceta', $busqueda)
                    ->where(function($query) use ($mesActual, $mesAnterior) {
                        $query->whereMonth('FechaReceta', $mesActual->month)
                              ->orWhereMonth('FechaReceta', $mesAnterior->month);
                    })
                    ->whereYear('FechaReceta', $mesActual->year)
                    ->get();
        
        $recetaServ = RecetaServ::with(['detalles.item', 'detalles.diagnostico'])
                    ->where('idReceta', $busqueda)
                    ->where(function($query) use ($mesActual, $mesAnterior) {
                        $query->whereMonth('FechaReceta', $mesActual->month)
                              ->orWhereMonth('FechaReceta', $mesAnterior->month);
                    })
                    ->whereYear('FechaReceta', $mesActual->year)
                    ->get();
        
        $resultadosCombinados = $recetaFarm->merge($recetaServ);

        if ($resultadosCombinados->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontraron recetas del año actual con el valor proporcionado',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => PacienteRecetasResource::collection($resultadosCombinados)
        ]);
    }
}
