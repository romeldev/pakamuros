<?php

namespace Modules\Common\Http\Controllers;

use App\Services\Jasper;
use Illuminate\Http\Request;
use App\Services\TicketGenerator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\DetalleDosis;
use App\SIGH\Models\Common\RecetaCabeceraUltima;
use Illuminate\Support\Facades\Validator;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Common\RecetaDetalleFarm;
use App\SIGH\Models\Common\RecetaDetalleItem;
use App\SIGH\Models\Common\RecetaDetalleUltima;
use App\SIGH\Models\Common\RecetaGeneral;
use Modules\Common\Http\Requests\RecetaFarmRequest;
use Modules\Common\Http\Resources\RecetaCabeceraUltimaResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\RecetaGeneralResource;
use Modules\Common\Http\Resources\RecetasShowResource;

class RecetaQuirurgicoController extends Controller
{
    // public function index()
    // {
    //     try {
    //         $recetas = RecetaGeneral::with(['atencion', 'detalles']) // Cargar relaciones si es necesario
    //             ->orderBy('IdRecetaGeneral')
    //             ->get();

    //         return RecetaGeneralResource::collection($recetas);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'error' => 'Error al obtener las recetas',
    //             'details' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    public function index()
    {
        try {
            $recetas = RecetaGeneral::orderBy('IdRecetaGeneral')->get(); // Sin relaciones

            return RecetaGeneralResource::collection($recetas);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener las recetas',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    
    
    
    public function store(Request $request)
    {
       // dd($request->all()); // Verifica la estructura exacta que estás recibiendo
    
        $receta = RecetaGeneral::create([
            'IdAtencion' => $request->IdAtencion,
            'FechaRegistro' => $request->Fecha
        ]);
    
        // Guardar los detalles de la receta
        foreach ($request->Detalles as $detalle) {
            $recetaDetalle = RecetaCabeceraUltima::create([
                'IdRecetaGeneral' => $receta->IdRecetaGeneral,
                'IdReceta' => $detalle['IdReceta'],
             //   'DosisUnitaria' => $detalle['DosisUnitaria']
            ]);
    
            // Guardar los detalles de la dosis
            if (isset($detalle['Detalles'])) {
                foreach ($detalle['Detalles'] as $dosis) {
                    RecetaDetalleUltima::create([
                        'idRecetaDetalleUlima' => $recetaDetalle->id,
                         'DosisUnitaria' => $dosis['DosisUnitaria'],
                         'IdReceta' => $detalle['IdReceta'], // Clave foránea correcta
                         'IdItem' => $dosis['IdItem'],
                         'FechaRegistro' => $request->Fecha
                      /*  'FechaRegistro' => now(),
                        'Estado' => 1,
                        'IdItem' => $dosis['IdItem'] */
                    ]);
                }
            }
        }
    
        return response()->json(['message' => 'Receta guardada con éxito'], 201);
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

    public function show(RecetaGeneral $recetaQuirurgico)
    {
        $recetaQuirurgico->load('CabecerasReceta.detalles'); // Carga todas las relaciones necesarias
        return new RecetasShowResource($recetaQuirurgico);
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
