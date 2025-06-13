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
            // 'FechaRegistro' => $request->Fecha
            'FechaRegistro' =>  now(),
        ]);
        foreach ($request->Detalles as $detalle) {
            $recetaDetalle = RecetaCabeceraUltima::create([
                'IdRecetaGeneral' => $receta->IdRecetaGeneral,
                'IdReceta' => $detalle['IdReceta'],
                //   'DosisUnitaria' => $detalle['DosisUnitaria']
            ]);
            $recetaDetalleUltima = RecetaDetalleUltima::create([
                'idRecetaDetalleUlima' => $recetaDetalle->id,
                'DosisUnitaria' => array_sum($detalle['Dosis']),
                'IdReceta' => $detalle['IdReceta'],
                'IdItem' => $detalle['IdItem'],
                'IdVia' => $detalle['IdVia'], //se agrego
                'FechaRegistro' => $request->Fecha,
                'IdRecetaCabeceraUltima' => $recetaDetalle->id
            ]);

            foreach ($detalle['Dosis'] as $key => $value) {
                DetalleDosis::create([
                    'Dosis' => $value,
                    'IdItem' => $detalle['IdItem'],
                    'idRecetaDetalleUlima' => $recetaDetalleUltima->id,
                    'HoraRegistro' => $request->Horas[$key] ?? null,
                    'Estado' => 1,
                    'IdVia' => $detalle['IdVia'] ?? null,
                ]);
            }
        }

        return response()->json(['message' => 'Receta guardada con éxito'], 201);
    }

    public function show(RecetaGeneral $recetaQuirurgico, Request $request)
    {
        $recetaQuirurgico->load('CabecerasReceta.detalles.detallesDosis');
        //DD("HOLA");
        // dd($recetaQuirurgico->toArray()); // Verifica si "detallesDosis" aparece en la salida
        return new RecetaGeneralResource($recetaQuirurgico);
    }

    public function update(Request $request, RecetaGeneral $recetaFarm)
    {
        DB::connection()->beginTransaction();
        try {
            // Actualizar receta general
            $recetaFarm->update([
                'IdAtencion' => $request->IdAtencion,
                'FechaRegistro' => $request->FechaRegistro ?? now(),
            ]);
            // Recuperar todos los idRecetaDetalleUlima actuales para eliminarlos
            $idsParaEliminarRecetaDetalleUltima = DB::table('cqx_RecetaCabeceraUltima')
                //->where('IdRecetaGeneral', $recetaFarm->IdRecetaGeneral)
                ->where('IdRecetaGeneral', $request->IdRecetaGeneral)
                ->pluck('id');

            // dd( $idsParaEliminarRecetaDetalleUltima );
            // Recuperar todos los idRecetaDetalleUlima actuales para eliminarlos
            $idsParaEliminarDetallesDosis =  DB::table('cqx_RecetaDetalleUltima')
                ->whereIn('IdRecetaCabeceraUltima', $idsParaEliminarRecetaDetalleUltima)
                ->pluck('id');

            // Eliminar RecetaDetalleUltima
            DB::table('cqx_RecetaDetalleUltima')
                ->whereIn('IdRecetaCabeceraUltima', $idsParaEliminarRecetaDetalleUltima)
                ->delete();

            // Eliminar Dosis relacionadas
            DB::table('cqx_DetalleDosis')
                ->whereIn('idRecetaDetalleUlima', $idsParaEliminarDetallesDosis)
                ->delete();
            // ELiminar
            $idsParaEliminarRecetaDetalleUltima = DB::table('cqx_RecetaCabeceraUltima')
                ->whereIn('id', $idsParaEliminarRecetaDetalleUltima)
                ->delete();

            foreach ($request->Detalles as $detalle) {
                // dd($request->Detalles);
                $recetaDetalle = RecetaCabeceraUltima::create([
                    'IdRecetaGeneral' => $detalle['IdRecetaGeneral'],
                    'IdReceta' => $detalle['IdReceta'],
                ]);

                $recetaDetalleUltima = RecetaDetalleUltima::create([
                    'DosisUnitaria' => $detalle['DosisUnitaria'][0] ?? null,
                    'IdReceta' => $detalle['IdReceta'],
                    'IdItem' => $detalle['IdItem'][0] ?? null,
                    'FechaRegistro' => $request->Fecha,
                    'IdVia' => $detalle['IdVia'][0] ?? null, //se agrego
                    'IdRecetaCabeceraUltima' => $recetaDetalle->id,
                ]);

                foreach ($detalle['Dosis'] as $key => $value) {
                    DetalleDosis::create([
                        'Dosis' => $value,
                        'IdItem' => $detalle['IdItem'][0] ?? null,
                        'idRecetaDetalleUlima' => $recetaDetalleUltima->id,
                        'HoraRegistro' => $request['Horas'][$key] ?? null,
                        'Estado' => 1,
                        'IdVia' => $detalle['IdVia'][0] ?? null,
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
    public function destroy(RecetaGeneral $recetaFarm, Request $request)
    {

        DB::connection()->beginTransaction();

        try {
            $RecetaGeneral = DB::table('cqx_RecetasGeneral')
                ->where('IdRecetaGeneral', $request->IdRecetaGeneral)
                ->delete();
            // Obtener IDs relacionados
            $idsCabeceraUltima = DB::table('cqx_RecetaCabeceraUltima')
                ->where('IdRecetaGeneral', $request->IdRecetaGeneral)
                ->pluck('id');

            $idsDetalleUltima = DB::table('cqx_RecetaDetalleUltima')
                ->whereIn('IdRecetaCabeceraUltima', $idsCabeceraUltima)
                ->pluck('id');

            // Eliminar dosis
            DB::table('cqx_DetalleDosis')
                ->whereIn('idRecetaDetalleUlima', $idsDetalleUltima)
                ->delete();

            // Eliminar detalles
            DB::table('cqx_RecetaDetalleUltima')
                ->whereIn('IdRecetaCabeceraUltima', $idsCabeceraUltima)
                ->delete();

            // Eliminar cabeceras
            DB::table('cqx_RecetaCabeceraUltima')
                ->whereIn('id', $idsCabeceraUltima)
                ->delete();

            // Eliminar la receta general
            $recetaFarm->delete();

            DB::connection()->commit();

            return response()->json(['message' => 'Receta eliminada correctamente.'], 200);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
