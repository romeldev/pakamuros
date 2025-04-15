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
    public function index(Request $request)
    {
        $data = InstrumentoEnfermeria::paginate($request->itemsPerPage ?? 5);
    
        return InstrumentoEnfermeriaResource::collection($data);
    }



    public function store(Request $request)
    {
        $instrumento = InstrumentoEnfermeria::create([
            'IdProgramacion' => $request->IdProgramacion,
            'FechaRegistro' => $request->FechaCreacion ?? now(),
        ]);
        if (is_array($request->Equipos) && count($request->Equipos) > 0) {
            foreach ($request->Equipos as $equipo) {
                $cantidadPiezas = $equipo['CantidadPiezas'] ?? [];
                $contenido = $equipo['Contenido'] ?? [];
                $count = count($cantidadPiezas);
                if (count($contenido) === $count) {
                    for ($i = 0; $i < $count; $i++) {
                        SetEquipoRopaDetalles::create([
                            'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                            'Procedencia' => $equipo['Descripcion'] ?? null,
                            'IdSetEquipoRopa' => $equipo['IdSetEquipoRopa'] ?? null,
                            'Cantidad' => $cantidadPiezas[$i],
                            'Contenido' => $contenido[$i],
                            'Nombre' => $equipo['Nombre'] ?? null,
                            'TotalPiezas' => $equipo['TotalPiezas'] ?? null,
                            'Observaciones' => $equipo['Observaciones'] ?? null,
                            'FechaCreacion' => now(),
                        ]);
                    }
                } else {
                    return response()->json(['message' => 'Los arrays de cantidades, contenidos e idProcedencia deben tener el mismo tamaño'], 400);
                }
            }
        }

        if (is_array($request->Instrumentos) && count($request->Instrumentos) > 0) {
            foreach ($request->Instrumentos as $instrumentoData) {
                $cantidadPiezas = $instrumentoData['CantidadPiezas'] ?? [];
                $contenido = $instrumentoData['Contenido'] ?? [];
                $count = count($cantidadPiezas);
                if (count($contenido) === $count) {
                    for ($i = 0; $i < $count; $i++) {
                        SetMaterialesDetalles::create([
                            'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                            'IdSetMateriales' => $instrumentoData['IdSetMateriales'] ?? null,
                            'Cantidad' => $cantidadPiezas[$i],
                            'Contenido' => $contenido[$i],
                            'Nombre' => $instrumentoData['Nombre'] ?? null,
                            'TotalPiezas' => $instrumentoData['TotalPiezas'] ?? null,
                            'Observaciones' => $instrumentoData['Observaciones'] ?? null,
                            'FechaCreacion' => now(),
                        ]);
                    }
                } else {
                    return response()->json(['message' => 'Los arrays de cantidades, contenidos e idProcedencia deben tener el mismo tamaño'], 400);
                }
            }
        }
        if (is_array($request->Insumos) && count($request->Insumos) > 0) {
            foreach ($request->Insumos as $insumoData) {
                $cantidadUsada = $insumoData['CantidadUsada'] ?? [];
                $contenido = $insumoData['Contenido'] ?? [];
                $count = count($cantidadUsada);
                if (count($contenido) === $count) {
                    for ($i = 0; $i < $count; $i++) {
                        AdmiMecEnfermeria::create([
                            'IdInstrumentoEnfermeria' => $instrumento->IdInstrumentoEnfermeria,
                            'IdReceta' => $insumoData['IdReceta'] ?? null,
                            'IdProgramacion' => $request->IdProgramacion,
                            'CantidadUsada' => $cantidadUsada[$i],
                            'Contenido' => $contenido[$i],
                            'Observaciones' => $insumoData['Observaciones'] ?? null,
                            'FechaCreacion' => now(),
                        ]);
                    }
                } else {
                    return response()->json(['message' => 'Los arrays de cantidades, contenidos e idProcedencia deben tener el mismo tamaño'], 400);
                }
            }
        }
        return response()->json(['message' => 'Registro guardado con éxito'], 201);
    }
    public function update(Request $request, InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        DB::connection()->beginTransaction();
        try {
            // Actualiza los datos principales
            $instrumentoEnfermeria->update([
                'IdProgramacion' => $request->IdProgramacion,
                'FechaRegistro' => $request->FechaCreacion ?? now(),
            ]);
    
            // Elimina detalles previos
            $instrumentoEnfermeria->detalle()->delete();          // Materiales
            $instrumentoEnfermeria->detalleSetRopa()->delete();   // Equipos
            $instrumentoEnfermeria->detalleMedic()->delete();     // Insumos
    
            // === Insertar nuevos detalles: EQUIPOS (ropa) ===
            if (is_array($request->Equipos)) {
                foreach ($request->Equipos as $equipo) {
                    $cantidadPiezas = is_array($equipo['CantidadPiezas'] ?? null) ? $equipo['CantidadPiezas'] : [];
                    $contenido = is_array($equipo['Contenido'] ?? null) ? $equipo['Contenido'] : [];
    
                    if (count($contenido) === count($cantidadPiezas)) {
                        for ($i = 0; $i < count($cantidadPiezas); $i++) {
                            $instrumentoEnfermeria->detalleSetRopa()->create([
                                'IdSetEquipoRopa' => $equipo['IdSetEquipoRopa'] ?? null,
                                'Cantidad' => $cantidadPiezas[$i],
                                'Contenido' => $contenido[$i],
                                'Nombre' => $equipo['Nombre'] ?? null,
                                'TotalPiezas' => $equipo['TotalPiezas'] ?? null,
                                'Observaciones' => $equipo['Observaciones'] ?? null,
                                'FechaCreacion' => now(),
                            ]);
                        }
                    }
                }
            }
    
            // === Insertar nuevos detalles: INSTRUMENTOS (materiales) ===
            if (is_array($request->Instrumentos)) {
                foreach ($request->Instrumentos as $instrumentoData) {
                    $cantidadPiezas = is_array($instrumentoData['CantidadPiezas'] ?? null) ? $instrumentoData['CantidadPiezas'] : [];
                    $contenido = is_array($instrumentoData['Contenido'] ?? null) ? $instrumentoData['Contenido'] : [];
    
                    if (count($contenido) === count($cantidadPiezas)) {
                        for ($i = 0; $i < count($cantidadPiezas); $i++) {
                            $instrumentoEnfermeria->detalle()->create([
                                'IdSetMateriales' => $instrumentoData['IdSetMateriales'] ?? null,
                                'Cantidad' => $cantidadPiezas[$i],
                                'Contenido' => $contenido[$i],
                                'Nombre' => $instrumentoData['Nombre'] ?? null,
                                'TotalPiezas' => $instrumentoData['TotalPiezas'] ?? null,
                                'Observaciones' => $instrumentoData['Observaciones'] ?? null,
                                'FechaCreacion' => now(),
                            ]);
                        }
                    }
                }
            }
    
            // === Insertar nuevos detalles: INSUMOS ===
            if (is_array($request->Insumos)) {
                foreach ($request->Insumos as $insumoData) {
                    $cantidadUsada = is_array($insumoData['CantidadUsada'] ?? null) ? $insumoData['CantidadUsada'] : [];
                    $contenido = is_array($insumoData['Contenido'] ?? null) ? $insumoData['Contenido'] : [];
    
                    if (count($contenido) === count($cantidadUsada)) {
                        for ($i = 0; $i < count($cantidadUsada); $i++) {
                            $instrumentoEnfermeria->detalleMedic()->create([
                                'IdReceta' => $insumoData['IdReceta'] ?? null,
                                'IdProgramacion' => $request->IdProgramacion,
                                'CantidadUsada' => $cantidadUsada[$i],
                                'Contenido' => $contenido[$i],
                                'Observaciones' => $insumoData['Observaciones'] ?? null,
                                'FechaCreacion' => now(),
                            ]);
                        }
                    }
                }
            }
    
            DB::connection()->commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 200);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    



    public function show(InstrumentoEnfermeria $instrumentoEnfermeria)
    {
        $instrumentoEnfermeria->load('detalle'); // Cargar detalles explícitamente
        return new InstrumentoEnfermeriaResource($instrumentoEnfermeria);
    }

    // public function update(Request $request, InstrumentoEnfermeria $instrumentoEnfermeria)
    // {
    //     DB::connection()->beginTransaction();
    //     try {
    //         // Actualizar los datos principales
    //         $instrumentoEnfermeria->update([
    //             'IdProgramacion' => $request->IdProgramacion,
    //             'FechaRegistro' => $request->FechaCreacion ?? now(),
    //         ]);

    //         // Eliminar detalles anteriores
    //         $instrumentoEnfermeria->detalle()->delete();

    //         // Insertar nuevos detalles (Equipos)
    //         if (is_array($request->Equipos)) {
    //             foreach ($request->Equipos as $equipo) {
    //                 $instrumentoEnfermeria->detalle()->create([
    //                     'IdProgramacion' => $request->IdProgramacion,
    //                     'IdInstrumento' => $equipo['IdInstrumento'] ?? null,
    //                     'IdTipoInstrumento' => $equipo['IdTipoInstrumento'] ?? null,
    //                     'Cantidad' => $equipo['Cantidad'] ?? null,
    //                     'Observaciones' => $equipo['Observaciones'] ?? null,
    //                     'FechaCreacion' => now(),
    //                 ]);
    //             }
    //         }

    //         // Insertar nuevos detalles (Instrumentos)
    //         if (is_array($request->Instrumentos)) {
    //             foreach ($request->Instrumentos as $instrumentoData) {
    //                 $instrumentoEnfermeria->detalle()->create([
    //                     'IdProgramacion' => $request->IdProgramacion,
    //                     'IdInstrumento' => $instrumentoData['IdInstrumento'] ?? null,
    //                     'IdTipoInstrumento' => $instrumentoData['IdTipoInstrumento'] ?? null,
    //                     'Cantidad' => $instrumentoData['Cantidad'] ?? null,
    //                     'Observaciones' => $instrumentoData['Observaciones'] ?? null,
    //                     'FechaCreacion' => now(),
    //                 ]);
    //             }
    //         }

    //         DB::connection()->commit();
    //         return response()->json(['message' => 'Registro actualizado con éxito'], 200);
    //     } catch (\Exception $e) {
    //         DB::connection()->rollBack();
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    

    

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
