<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\Services\Jasper;
use Illuminate\Http\Request;
use App\Services\TicketGenerator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\RecetaFarm;
use Modules\CentroQuirurgico\Models\DetalleDosis;
use Modules\CentroQuirurgico\Models\RecetaCabeceraUltima;
use Modules\CentroQuirurgico\Models\RecetaDetalleUltima;
use Illuminate\Support\Facades\Validator;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Common\RecetaDetalleFarm;
use App\SIGH\Models\Common\RecetaDetalleItem;
use Modules\CentroQuirurgico\Models\RecetaGeneral;
use Modules\Common\Http\Requests\RecetaFarmRequest;
use Modules\Common\Http\Resources\RecetaCabeceraUltimaResource;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\CentroQuirurgico\Http\Resources\RecetaGeneralResource;
use Modules\Common\Http\Resources\RecetasShowResource;

class RecetaQuirurgicoController extends Controller
{
    public function index(Request $request)
    {
        try {
            $recetas = RecetaGeneral::where('IdAtencion', $request->IdAtencion)
                ->orderBy('IdRecetaGeneral')->get(); // Sin relaciones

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
        foreach ($request->Detalles as $detalle) {
            $recetaDetalle = RecetaCabeceraUltima::create([
                'IdRecetaGeneral' => $receta->IdRecetaGeneral,
                'IdReceta' => $detalle['IdReceta'],
                //   'DosisUnitaria' => $detalle['DosisUnitaria']
            ]);
            // Guardar los detalles de la dosis
            if (isset($detalle['Detalles'])) {
                foreach ($detalle['Detalles'] as $dosis) {


                    $recetaDetalleUltima = RecetaDetalleUltima::create([
                        'idRecetaDetalleUlima' => $recetaDetalle->id,
                        'DosisUnitaria' => array_sum($dosis['DosisUnitariaAnestesiologo']),
                        'IdReceta' => $detalle['IdReceta'],
                        'IdItem' => $dosis['IdItem'],
                        'FechaRegistro' => $request->Fecha,
                        'IdRecetaCabeceraUltima' => $recetaDetalle->id
                    ]);

                    foreach ($dosis['DosisUnitariaAnestesiologo'] as $key => $value) {
                        DetalleDosis::create([
                            'Dosis' => $value,
                            'IdItem' => $dosis['IdItem'],
                            'idRecetaDetalleUlima' => $recetaDetalleUltima->id, 
                            'HoraRegistro' => $dosis['HorasDosis'][$key] ?? null,
                            'Estado' => 1, 
                            'IdVia' => $dosis['IdVia'] ?? null,
                        ]);
                    }
                }
            }
        }

        return response()->json(['message' => 'Receta guardada con éxito'], 201);
    }
//     public function store(Request $request)
// {
//     // Puedes usar esto para ver toda la estructura si lo deseas
//     // dd($request->all());

//     $receta = RecetaGeneral::create([
//         'IdAtencion' => $request->IdAtencion,
//         'FechaRegistro' => $request->Fecha
//     ]);

//     foreach ($request->Detalles as $detalle) {
//         $recetaDetalle = RecetaCabeceraUltima::create([
//             'IdRecetaGeneral' => $receta->IdRecetaGeneral,
//             'IdReceta' => $detalle['IdReceta'],
//             // 'DosisUnitaria' => $detalle['DosisUnitaria']
//         ]);

//         // Guardar los detalles de la dosis
//         if (isset($detalle['Detalles'])) {
//             foreach ($detalle['Detalles'] as $dosis) {

//                 // Agrega esta línea para depurar y ver qué datos estás recibiendo
//                // dd($dosis);

//                 // Valida que exista IdItem antes de acceder
//                 if (!isset($dosis['IdItem'])) {
//                     return response()->json(['message' => 'Falta el campo IdItem en uno de los detalles.'], 422);
//                 }

//                 $recetaDetalleUltima = RecetaDetalleUltima::create([
//                     'idRecetaDetalleUlima' => $recetaDetalle->id,
//                     'DosisUnitaria' => array_sum($dosis['DosisUnitariaAnestesiologo']),
//                     'IdReceta' => $detalle['IdReceta'],
//                     'IdItem' => $dosis['IdItem'],
//                     'FechaRegistro' => $request->Fecha,
//                     'IdRecetaCabeceraUltima' => $recetaDetalle->id
//                 ]);

//                 foreach ($dosis['DosisUnitariaAnestesiologo'] as $key => $value) {
//                     DetalleDosis::create([
//                         'Dosis' => $value,
//                         'IdItem' => $dosis['IdItem'],
//                         'idRecetaDetalleUlima' => $recetaDetalleUltima->id, 
//                         'HoraRegistro' => $dosis['HorasDosis'][$key] ?? null,
//                         'Estado' => 1, 
//                         'IdVia' => $dosis['IdVia'] ?? null,
//                     ]);
//                 }
//             }
//         }
//     }

//     return response()->json(['message' => 'Receta guardada con éxito'], 201);
// }



    // public function update(RecetaFarmRequest $request, RecetaFarm $recetaFarm)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     try {
    //         $recetaFarm->saveData($request);
    //         // return new RecetaFarmResource($recetaFarm);
    //         DB::connection('sigh')->commit();
    //         return new RecetaFarmResource($recetaFarm);
    //     } catch (\Exception $e) {
    //         DB::connection('sigh')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

    public function show(RecetaGeneral $recetaQuirurgico, Request $request)
    {


        $recetaQuirurgico->load('CabecerasReceta.detalles.detallesDosis');
        //DD("HOLA");
        // dd($recetaQuirurgico->toArray()); // Verifica si "detallesDosis" aparece en la salida
        return new RecetaGeneralResource($recetaQuirurgico);
    }
    // public function destroy(RecetaFarm $recetaFarm)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     try {
    //         $recetaFarm->removeData();
    //         // return response()->json(['deleted' => true]);
    //         DB::connection('sigh')->commit();
    //         return response()->json(['deleted' => true]);
    //     } catch (\Exception $e) {
    //         DB::connection('sigh')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }


}
