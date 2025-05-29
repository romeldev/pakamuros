<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Jobs\DuplicarSignoVitalJob;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Modules\CentroQuirurgico\Models\AdmiMecEnfermeria;
use Modules\CentroQuirurgico\Models\InstrumentoDetalle;
use Modules\CentroQuirurgico\Models\InstrumentoEnfermeria;
use Modules\CentroQuirurgico\Models\SetEquipoRopaDetalles;
use Modules\CentroQuirurgico\Models\SetMaterialesDetalles;
use Modules\CentroQuirurgico\Http\Requests\InstrumentoEnfermeriaRequest;
use Modules\CentroQuirurgico\Http\Resources\InstrumentoEnfermeriaResource;

class InstrumentoEnfermeriaController extends Controller
{
    // public function index(Request $request)
    // {
    //     $data = InstrumentoEnfermeria::paginate($request->itemsPerPage ?? 5);
    
    //     return InstrumentoEnfermeriaResource::collection($data);
    // }
    public function index(Request $request)
    {
         $instrumento  = InstrumentoEnfermeria::where('IdProgramacion',$request->IdProgramacion)->get();
         return response()->json([
            'data' => [
                'InstrumentoEnfermeria' => InstrumentoEnfermeriaResource::collection($instrumento)
            ]
        ]);
    }


    public function store(Request $request)
    {
        $instrumento = InstrumentoEnfermeria::create([
            'IdProgramacion' => $request->IdProgramacion,
            'FechaRegistro' => $request->FechaCreacion ?? now(),
        ]);
   
        foreach ($request->Equipos as $equipo) {
            SetEquipoRopaDetalles::create([
                'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                'Procedencia' => $equipo['Descripcion'] ?? null,
                'IdSetEquipoRopa' => $equipo['IdSetEquipoRopa'] ?? null,
                'Cantidad' => $equipo['CantidadPiezas'] ?? 0,
                'Contenido' => $equipo['Contenido'] ?? '',
                'Nombre' => $equipo['Nombre'] ?? null,
                'TotalPiezas' => $equipo['TotalPiezas'] ?? null,
                'Observaciones' => $equipo['Observaciones'] ?? null,
                'FechaCreacion' => now(),
            ]);
        }

        foreach ($request->Instrumentos as $instrumentoData) {
            SetMaterialesDetalles::create([
                'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                'IdSetMateriales' => $instrumentoData['IdSetMateriales'] ?? null,
                'Cantidad' => $instrumentoData['CantidadPiezas'] ?? 0,
                'Contenido' => $instrumentoData['Contenido'] ?? '',
                'Nombre' => $instrumentoData['Nombre'] ?? null,
                'TotalPiezas' => $instrumentoData['TotalPiezas'] ?? null,
                'Observaciones' => $instrumentoData['Observaciones'] ?? null,
                'FechaCreacion' => now(),
            ]);
        }

        foreach ($request->Insumos as $insumoData) {
            AdmiMecEnfermeria::create([
                'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                'IdReceta' => $insumoData['IdReceta'] ?? null,
                'IdProgramacion' => $request->IdProgramacion,
                'CantidadUsada' => $insumoData['CantidadUsada'] ?? 0,
                'Contenido' => $insumoData['Contenido'] ?? '',
               // 'Observaciones' => $insumoData['Observaciones'] ?? null,
                'ObservacionesMedicamentos' => $insumoData['ObservacionesMedicamentos'] ?? null,
                'FechaCreacion' => now(),
            ]);
        }
        return response()->json(['message' => 'Registro guardado con éxito'], 201);
    }
    public function update(Request $request, InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        DB::connection()->beginTransaction();
        try {
            // Actualizar los datos principales del InstrumentoEnfermeria
            $instrumentoEnfermeria->update([
                'IdProgramacion' => $request->IdProgramacion,
                'FechaRegistro' => $request->FechaCreacion ?? now(),
            ]);
    
            // Eliminar los detalles previos
            $instrumentoEnfermeria->detalle()->delete();          // Materiales
            $instrumentoEnfermeria->detalleSetRopa()->delete();   // Equipos
            $instrumentoEnfermeria->detalleMedic()->delete();     // Insumos
    
            // === Insertar nuevos detalles: EQUIPOS (ropa) ===
            if (is_array($request->Equipos)) {
                foreach ($request->Equipos as $equipo) {
                    SetEquipoRopaDetalles::create([
                        'IdInstrumentoEnfermeria' => $instrumentoEnfermeria->IdInstrumentoEnfermeria,
                        'Procedencia' => $equipo['Descripcion'] ?? null,
                        'IdSetEquipoRopa' => $equipo['IdSetEquipoRopa'] ?? null,
                        'Cantidad' => $equipo['CantidadPiezas'] ?? 0,
                        'Contenido' => $equipo['Contenido'] ?? '',
                        'Nombre' => $equipo['Nombre'] ?? null,
                        'TotalPiezas' => $equipo['TotalPiezas'] ?? null,
                        'Observaciones' => $equipo['Observaciones'] ?? null,
                        'FechaCreacion' => now(),
                    ]);
                }
            }
    
            // === Insertar nuevos detalles: INSTRUMENTOS (materiales) ===
            if (is_array($request->Instrumentos)) {
                foreach ($request->Instrumentos as $instrumentoData) {
                    SetMaterialesDetalles::create([
                        'IdInstrumentoEnfermeria' => $instrumentoEnfermeria->IdInstrumentoEnfermeria,
                        'IdSetMateriales' => $instrumentoData['IdSetMateriales'] ?? null,
                        'Cantidad' => $instrumentoData['CantidadPiezas'] ?? 0,
                        'Contenido' => $instrumentoData['Contenido'] ?? '',
                        'Nombre' => $instrumentoData['Nombre'] ?? null,
                        'TotalPiezas' => $instrumentoData['TotalPiezas'] ?? null,
                        'Observaciones' => $instrumentoData['Observaciones'] ?? null,
                        'FechaCreacion' => now(),
                    ]);
                }
            }
    
            // === Insertar nuevos detalles: INSUMOS ===
            if (is_array($request->Insumos)) {
                foreach ($request->Insumos as $insumoData) {
                    AdmiMecEnfermeria::create([
                        'IdInstrumentoEnfermeria' => $instrumentoEnfermeria->IdInstrumentoEnfermeria,
                        'IdReceta' => $insumoData['IdReceta'] ?? null,
                        'IdProgramacion' => $request->IdProgramacion,
                        'CantidadUsada' => $insumoData['CantidadUsada'] ?? 0,
                        'Contenido' => $insumoData['Contenido'] ?? '',
                     //   'Observaciones' => $insumoData['Observaciones'] ?? null,
                        'ObservacionesMedicamentos' => $insumoData['ObservacionesMedicamentos'] ?? null,
                        'FechaCreacion' => now(),
                    ]);
                }
            }
    
            // Confirmar la transacción
            DB::connection()->commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 200);
        } catch (\Exception $e) {
            // Revertir la transacción en caso de error
            DB::connection()->rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

    public function show(InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        $instrumentoEnfermeria->load('detalle'); // Cargar detalles explícitamente
        return new InstrumentoEnfermeriaResource($instrumentoEnfermeria);
    }


    public function destroy(InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        DB::connection()->beginTransaction();
        try {
            // Eliminar primero los detalles asociados
            $instrumentoEnfermeria->detalle()->delete();

            // Luego eliminar el instrumento principal
            $deleted = $instrumentoEnfermeria->delete();

            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
