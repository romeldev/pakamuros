<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Jobs\DuplicarSignoVitalJob;
use Illuminate\Support\Facades\Validator;
use Modules\CentroQuirurgico\Models\SignoVital;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Modules\CentroQuirurgico\Http\Requests\SignoVitalRequest;
use Modules\CentroQuirurgico\Http\Resources\SignoVitalResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Bus;

class SignoVitalController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $data = SignoVital::whereIn('IdAtencion', [$request->IdAtencion, $request->IdEmerHosp])
            ->with(['Responsable'])
            ->orderBy('Fecha', 'desc')
            ->get();

        return SignoVitalResource::collection($data);
    }

    public function store(SignoVitalRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital = (new SignoVital())->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new SignoVitalResource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SignoVital $signoVital)
    {
        return new SignoVitalResource($signoVital);
    }

    public function update(SignoVitalRequest $request, SignoVital $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new SignoVitalResource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(SignoVital $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $signoVital->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    // public function iniciarDuplicacion()
    // {
    //     DB::connection()->beginTransaction();

    //     try {
    //         // Obtener el último registro
    //         $ultimoRegistro = SignoVital::latest('IdSignoVital')->first();

    //         if ($ultimoRegistro) {
    //             // Actualizar la fecha de registro (opcional, si es necesario)
    //            // $ultimoRegistro->FechaCreacion = now();
    //           //  $ultimoRegistro->Fecha = now();
    //           $ultimoRegistro->Fecha = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
    //             $ultimoRegistro->save();
    //         }

    //         DB::connection()->commit();
    //         return response()->json(['message' => 'Duplicación iniciada']);
    //     } catch (\Exception $e) {
    //         DB::connection()->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function iniciarDuplicacion()
    {
        DB::connection()->beginTransaction();

        try {
            $ultimoRegistro = SignoVital::latest('IdSignoVital')->first();

            if (!$ultimoRegistro) {
                return response()->json(['message' => 'No hay datos para duplicar'], 400);
            }

            $ultimoRegistro->Fecha = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
            $ultimoRegistro->save();

            DB::connection()->commit();
            return response()->json(['message' => 'Duplicación iniciada']);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function finalizarDuplicacion()
    {
        DB::connection()->beginTransaction();

        try {
            // Obtener el último registro
            $ultimoRegistro = SignoVital::latest('IdSignoVital')->first();

            if ($ultimoRegistro) {
                // Detener la duplicación (opcional, si es necesario)
                // $ultimoRegistro->FechaCreacion = now();
                // $ultimoRegistro->Fecha = now();
                $ultimoRegistro->Fecha = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                $ultimoRegistro->save();
            }

            DB::connection()->commit();
            return response()->json(['message' => 'Duplicación detenida']);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    // public function duplicarUltimoRegistro()
    // {
    //     DB::connection()->beginTransaction();

    //     try {
    //         // Obtener el último registro (el de IdSignoVital más alto)
    //         $ultimoRegistro = SignoVital::latest('IdSignoVital')->first();

    //         if ($ultimoRegistro) {
    //             // Duplicar el registro sin copiar la fecha original

    //             $nuevoRegistro = $ultimoRegistro->replicate();
    //             $nuevoRegistro->Presion = str_replace('\/', '/', $nuevoRegistro->Presion ?? '');
    //             $nuevoRegistro->Fecha = now();
    //             $nuevoRegistro->FechaCreacion = now();

    //             //  $nuevoRegistro->Fecha = \Carbon\Carbon::now('America/Lima')->format('Y-m-d H:i:s');

    //             //  dd($nuevoRegistro->toArray());

    //             $nuevoRegistro->save();
    //         }

    //         DB::connection()->commit();
    //         return response()->json($nuevoRegistro);
    //     } catch (\Exception $e) {
    //         DB::connection()->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function duplicarUltimoRegistro(Request $request)
    {
        DB::connection()->beginTransaction();

 
        try {
            $ultimoRegistro = SignoVital::where('IdAtencion',$request->IdAtencion)->latest('IdSignoVital')->first();

            if (!$ultimoRegistro) {
                return response()->json(['message' => 'No hay datos para duplicar'], 400);
            }

            $nuevoRegistro = $ultimoRegistro->replicate();
            $nuevoRegistro->Presion = str_replace('\/', '/', $nuevoRegistro->Presion ?? '');
            $nuevoRegistro->Fecha = now();
            $nuevoRegistro->FechaCreacion = now();
            $nuevoRegistro->save();

            DB::connection()->commit();
            return response()->json($nuevoRegistro);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    // public function obtenerHistorialAgrupado($idAtencion)
    // {
    //     // Obtener los signos vitales de la atención específica
    //     $signosVitales = SignoVital::where('IdAtencion', $idAtencion)->get();

    //     // Transformar datos usando el Resource
    //     $datosTransformados = SignoVitalResource::collection($signosVitales)->toArray(request());

    //     // Agrupar por cada campo
    //     $datosAgrupados = [];
    //     foreach ($datosTransformados as $registro) {
    //         foreach ($registro as $key => $value) {
    //             if (!isset($datosAgrupados[$key])) {
    //                 $datosAgrupados[$key] = [];
    //             }
    //             if (!is_null($value)) {
    //                 $datosAgrupados[$key][] = $value;
    //             }
    //         }
    //     }

    //     return response()->json($datosAgrupados);
    // }
    public function obtenerHistorialAgrupado($idAtencion)
    {
        // Obtener los signos vitales de la atención específica
        $signosVitales = SignoVital::where('IdAtencion', $idAtencion)->get();

        // Transformar datos usando el Resource
        $datosTransformados = SignoVitalResource::collection($signosVitales)->toArray(request());

        // Inicializar array para agrupar datos
        $datosAgrupados = [
            'fechas' => []  // Agregar un array para las fechas
        ];

        foreach ($datosTransformados as $registro) {
            foreach ($registro as $key => $value) {
                if (!isset($datosAgrupados[$key])) {
                    $datosAgrupados[$key] = [];
                }
                if (!is_null($value)) {
                    $datosAgrupados[$key][] = $value;
                }
            }

            // Guardar la fecha en el array 'fechas'
            if (isset($registro['Fecha'])) {
                $datosAgrupados['fechas'][] = $registro['Fecha'];
            }
        }

        return response()->json($datosAgrupados);
    }
}
