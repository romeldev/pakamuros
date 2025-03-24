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
use Modules\CentroQuirurgico\Http\Requests\InstrumentoEnfermeriaRequest;
use Modules\CentroQuirurgico\Http\Resources\InstrumentoEnfermeriaResource;

class InstrumentoEnfermeriaController extends Controller
{
    public function index(Request $request)
    {
        $data = InstrumentoEnfermeria::paginate($request->itemsPerPage ?? 5);
    
        return InstrumentoEnfermeriaResource::collection($data);
    }

    // public function store(Request $request)
    // {

    //     // Crear el registro en la tabla principal
    //     $instrumento = InstrumentoEnfermeria::create([
    //         'IdProgramacion' => $request->IdProgramacion,
    //         'FechaRegistro' => $request->FechaCreacion ?? now() // Usar fecha actual si viene null

    //     ]);

    //     // Verificar y recorrer Equipos
    //     if (is_array($request->Equipos)) {
    //         foreach ($request->Equipos as $equipo) {
    //             InstrumentoDetalle::create([
    //                 'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
    //                 'IdProgramacion' => $request->IdProgramacion,
    //                 'IdInstrumento' => $equipo['IdInstrumento'] ?? null,
    //                 'IdTipoInstrumento' => $equipo['IdTipoInstrumento'] ?? null,
    //                 'Cantidad' => $equipo['Cantidad'] ?? null,
    //                 'Observaciones' => $equipo['Observaciones'] ?? null,
    //                 'FechaCreacion' => now(), // O usa la fecha que viene en la petición
    //             ]);
    //         }
    //     }

    //     // Verificar y recorrer Instrumentos
    //     if (is_array($request->Instrumentos)) {
    //         foreach ($request->Instrumentos as $instrumentoData) {
    //             InstrumentoDetalle::create([
    //                 'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
    //                 'IdProgramacion' => $request->IdProgramacion,
    //                 'IdInstrumento' => $instrumentoData['IdInstrumento'] ?? null,
    //                 'IdTipoInstrumento' => $instrumentoData['IdTipoInstrumento'] ?? null,
    //                 'Cantidad' => $instrumentoData['Cantidad'] ?? null,
    //                 'Observaciones' => $instrumentoData['Observaciones'] ?? null,
    //                 'FechaCreacion' => now(),
    //             ]);
    //         }
    //     }

    //     return response()->json(['message' => 'Registro guardado con éxito'], 201);
    // }
    public function store(Request $request)
    {
        // Crear el registro en la tabla principal
        $instrumento = InstrumentoEnfermeria::create([
            'IdProgramacion' => $request->IdProgramacion,
            'FechaRegistro' => $request->FechaCreacion ?? now() // Usar fecha actual si viene null
        ]);

        // Guardar Equipos
        if (is_array($request->Equipos)) {
            foreach ($request->Equipos as $equipo) {
                InstrumentoDetalle::create([
                    'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                    'IdProgramacion' => $request->IdProgramacion,
                    'IdInstrumento' => $equipo['IdInstrumento'] ?? null,
                    'IdTipoInstrumento' => $equipo['IdTipoInstrumento'] ?? null,
                    'Cantidad' => $equipo['Cantidad'] ?? null,
                    'Observaciones' => $equipo['Observaciones'] ?? null,
                    'FechaCreacion' => now(),
                ]);
            }
        }

        // Guardar Instrumentos
        if (is_array($request->Instrumentos)) {
            foreach ($request->Instrumentos as $instrumentoData) {
                InstrumentoDetalle::create([
                    'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                    'IdProgramacion' => $request->IdProgramacion,
                    'IdInstrumento' => $instrumentoData['IdInstrumento'] ?? null,
                    'IdTipoInstrumento' => $instrumentoData['IdTipoInstrumento'] ?? null,
                    'Cantidad' => $instrumentoData['Cantidad'] ?? null,
                    'Observaciones' => $instrumentoData['Observaciones'] ?? null,
                    'FechaCreacion' => now(),
                ]);
            }
        }

        // ✅ Guardar Insumos (Nueva Sección)
        if (is_array($request->Insumos)) {
            foreach ($request->Insumos as $insumo) {
                AdmiMecEnfermeria::create([
                    'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                    'IdProgramacion' => $request->IdProgramacion,
                    'IdReceta' => $insumo['IdReceta'] ?? null,  // Clave del insumo
                    'CantidadUsada' => $insumo['Cantidad'] ?? null,
                    'Observaciones' => $insumo['Observaciones'] ?? null,
                    'FechaCreacion' => now(),
                ]);
            }
        }

        return response()->json(['message' => 'Registro guardado con éxito'], 201);
    }




    public function show(InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        $instrumentoEnfermeria->load('detalle'); // Cargar detalles explícitamente
        return new InstrumentoEnfermeriaResource($instrumentoEnfermeria);
    }
    // public function update(InstrumentoEnfermeriaRequest $request, InstrumentoEnfermeria $instrumentoEnfermeria)
    // {
    //     DB::connection()->beginTransaction();
    //     try {
    //         $instrumentoEnfermeria->saveData($request);
    //         DB::connection()->commit();
    //         return new InstrumentoEnfermeriaResource($instrumentoEnfermeria);
    //     } catch (\Exception $e) {
    //         DB::connection()->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function update(Request $request, InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        DB::connection()->beginTransaction();
        try {
            // Actualizar los datos principales
            $instrumentoEnfermeria->update([
                'IdProgramacion' => $request->IdProgramacion,
                'FechaRegistro' => $request->FechaCreacion ?? now(),
            ]);
    
            // Eliminar detalles anteriores
            $instrumentoEnfermeria->detalle()->delete();
    
            // Insertar nuevos detalles (Equipos)
            if (is_array($request->Equipos)) {
                foreach ($request->Equipos as $equipo) {
                    $instrumentoEnfermeria->detalle()->create([
                        'IdProgramacion' => $request->IdProgramacion,
                        'IdInstrumento' => $equipo['IdInstrumento'] ?? null,
                        'IdTipoInstrumento' => $equipo['IdTipoInstrumento'] ?? null,
                        'Cantidad' => $equipo['Cantidad'] ?? null,
                        'Observaciones' => $equipo['Observaciones'] ?? null,
                        'FechaCreacion' => now(),
                    ]);
                }
            }
    
            // Insertar nuevos detalles (Instrumentos)
            if (is_array($request->Instrumentos)) {
                foreach ($request->Instrumentos as $instrumentoData) {
                    $instrumentoEnfermeria->detalle()->create([
                        'IdProgramacion' => $request->IdProgramacion,
                        'IdInstrumento' => $instrumentoData['IdInstrumento'] ?? null,
                        'IdTipoInstrumento' => $instrumentoData['IdTipoInstrumento'] ?? null,
                        'Cantidad' => $instrumentoData['Cantidad'] ?? null,
                        'Observaciones' => $instrumentoData['Observaciones'] ?? null,
                        'FechaCreacion' => now(),
                    ]);
                }
            }
    
            DB::connection()->commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 200);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

    // public function destroy(InstrumentoEnfermeria $instrumentoEnfermeria)
    // {
    //     DB::connection()->beginTransaction();
    //     try {
    //         $deleted = $instrumentoEnfermeria->deleteData();
    //         DB::connection()->commit();
    //         return response()->json(['deleted' => $deleted]);
    //     } catch (\Exception $e) {
    //         DB::connection()->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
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
