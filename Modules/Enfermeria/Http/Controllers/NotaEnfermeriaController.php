<?php

namespace Modules\Enfermeria\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use Modules\Enfermeria\Models\NotaPlan;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Enfermeria\Models\NotaEnfermeria;
use Modules\Enfermeria\Models\NotaEvaluacion;
use Modules\Enfermeria\Models\NotaDiagnostico;
use Modules\Enfermeria\Models\NotaIntervencion;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Modules\Enfermeria\Http\Requests\SignoVitalRequest;
use Modules\Enfermeria\Http\Resources\SignoVitalResource;
use Modules\Enfermeria\Http\Requests\NotaEnfermeriaRequest;
use Modules\Enfermeria\Http\Resources\NotaEnfermeriaResource;

class NotaEnfermeriaController extends Controller
{

    public function index(Request $request)
    {
        // Validar el campo IdAtencion en la solicitud
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        // Si la validación falla, devolver los errores
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Realizar la consulta a la base de datos para obtener los registros de EnfNotas
        $data = NotaEnfermeria::where('IdAtencion', $request->IdAtencion)
        ->orderBy('FechaApertura', 'DESC')
        ->orderBy('Estado', 'ASC')
        ->get();
        return NotaEnfermeriaResource::collection($data);
    }

    public function store(Request  $request)
    {
        // Log::info('Fecha Apertura: ' . $request);
        DB::connection()->beginTransaction();
        try {
            $notaEnfermeria = (new NotaEnfermeria())->saveData($request);
            DB::connection()->commit();
            return new NotaEnfermeriaResource($notaEnfermeria);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(NotaEnfermeria $notaEnefermeria)
    {
        return new NotaEnfermeriaResource($notaEnefermeria);
    }

    // public function obtenerultimafecha_apertura(NotaEnfermeria $notaEnefermeria){
    //     $notaDiag = NotaEnfermeria::orderBy('FechaApertura','desc')->first();
    //     return response()->json($notaDiag);

    // }
    public function obtenerultimafecha_apertura(NotaEnfermeria $notaEnefermeria){
        $notaDiag = NotaEnfermeria::orderBy('FechaCierre','desc')->first();
        return response()->json($notaDiag);

    }


    public function update(NotaEnfermeriaRequest $request, NotaEnfermeria $notaEnfermeria)
    {
        DB::connection()->beginTransaction();
        try {
            $notaEnfermeria = NotaEnfermeria::findOrFail();
            $notaEnfermeria->FechaCierre = $request->FechaCierre ?? $notaEnfermeria->FechaCierre;
            $notaEnfermeria->DatosSubjetivos = $request->DatosSubjetivos ?? $notaEnfermeria->DatosSubjetivos;
            $notaEnfermeria->DatosObjetivos = $request->DatosObjetivos ?? $notaEnfermeria->DatosObjetivos;
            $notaEnfermeria->Estado = $request->Estado ?? $notaEnfermeria->Estado;
            // Guarda los cambios en la tabla 'EnfNotasDiagnosticos'
            $notaEnfermeria->save();

            $notaDiag = NotaDiagnostico::findOrFail();
            $notaDiag->IdNota = $request->IdNota ?? $notaDiag->IdNota;
            $notaDiag->FechaRegistro = $request->FechaRegistro ?? $notaDiag->FechaRegistro;
            $notaDiag->Descripcion = $request->DescricionDiag ?? $notaDiag->DescricionDiag;
            // Guarda los cambios en la tabla 'EnfNotasDiagnosticos'
            $notaDiag->save();

            $notaPlan = NotaPlan::findOrFail();
            $notaPlan->IdNota = $request->IdNota ?? $notaPlan->IdNota;
            $notaPlan->FechaRegistro = $request->FechaRegistro ?? $notaPlan->FechaRegistro;
            $notaPlan->Descripcion = $request->DescripcionPlan ?? $notaPlan->DescripcionPlan;
            // Guarda los cambios en la tabla 'EnfNotasPlanes'
            $notaPlan->save();

            $notaInterv = NotaIntervencion::findOrFail();
            $notaInterv->IdNota = $request->IdNota ?? $notaInterv->IdNota;
            $notaInterv->FechaRegistro = $request->FechaRegistro ?? $notaInterv->FechaRegistro;
            $notaInterv->Descripcion = $request->DescripcionInterv ?? $notaInterv->DescripcionInterv;
            // Guarda los cambios en la tabla 'EnfNotasIntervenciones'
            $notaInterv->save();

            $notaEval = NotaEvaluacion::findOrFail();
            $notaEval->IdNota = $request->IdNota ?? $notaEval->IdNota;
            $notaEval->FechaRegistro = $request->FechaRegistro ?? $notaEval->FechaRegistro;
            $notaEval->Descripcion = $request->DescripcionEvol ?? $notaEval->DescripcionEvol;
            // Guarda los cambios en la tabla 'EnfNotasEvaluaciones'
            $notaEval->save();

            DB::connection()->commit();
            return new NotaEnfermeriaResource($notaEnfermeria);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function cerrarestadonota(NotaEnfermeria $NotaEnfermeria, $id, $fecha, $hora, $idmedico)
    {

        // $fechacierre = $fecha . ' ' . $hora;
        // date_default_timezone_set('America/Lima');

        $fechacierre = $fecha . ' ' . $hora; //aqui se concadena la fecha y hora
        $NotaEnfermeria = NotaEnfermeria::where('IdNota', $id)->first();
        $NotaEnfermeria->Estado = 1;
        // $NotaEnfermeria->FechaCierre = $fechacierre;
        $NotaEnfermeria->FechaCierre = $fechacierre ? Carbon::create($fechacierre)->format('d/m/Y H:i:s') : null;


        // $NotaEnfermeria->FechaCierre = $fechacierre? Carbon::create($fechacierre->FechaCierre)->format('d/m/Y') : null;
        // $NotaEnfermeria->FechaCierre = $fecha->FechaCierre? Carbon::create($fecha->FechaCierre)->format('d/m/Y') : null;
        $NotaEnfermeria->IdMedico = $idmedico;
        $NotaEnfermeria->save();
        return response()->json(['success' => true, 'message' => "Nota cerrada correctamente"]);
    }

    public function eliminarnota(NotaEnfermeria $NotaEnfermeria, $id)
    {
        DB::table('EnfNotas')->where('IdNota', $id)->delete();

        return response()->json(['success' => true, 'message' => "Nota eliminada correctamente"]);
    }

    // public function updatenotasnull($id, $detalle, $campo)
    // {
    //     try {
    //         $affectedRows = NotaEnfermeria::where('IdNota', $id)->update([$campo => $detalle]);
    //         $msm = '';
    //         switch ($campo) {
    //             case 'DatosSubjetivos':
    //                 $msm = 'Registro Exitoso';
    //                 break;
    //             case 'DatosObjetivos':
    //                 $msm = 'Registro Exitoso';
    //                 break;

    //             default:
    //                 # code...
    //                 break;
    //         }

    //         if ($affectedRows > 0) {
    //             return response()->json(['success' => true, 'message' => $msm]);
    //         } else {
    //             return response()->json(['error' => false, 'message' => 'ocurrio un error al actualizar, intentelo mas tarde']);
    //         }
    //     } catch (\Exception $e) {
    //         // Handle the exception
    //         return response()->json(['error' => false, 'message' => 'ocurrio un error al actualizar, intentelo mas tarde', 'mensaje' => $e->getMessage()]);
    //     }
    // }
    public function updatenotasnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('DatosSubjetivos'); // o cualquier otro campo que necesites actualizar
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaEnfermeria::where('IdNota', $id)->update([$campo => $detalle]);

            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'DatosSubjetivos':
                    case 'DatosObjetivos':
                        $msm = 'Registro Exitoso';
                        break;
                    default:
                        $msm = 'Registro Exitoso'; // Agrega casos adicionales si es necesario
                        break;
                }

                return response()->json(['success' => true, 'message' => $msm]);
            } else {
                return response()->json(['error' => true, 'message' => 'Ocurrió un error al actualizar, inténtelo más tarde']);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'Ocurrió un error al actualizar, inténtelo más tarde', 'details' => $e->getMessage()]);
        }
    }
    public function updatenotadatossubjetivossnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaEnfermeria::where('IdNota', $id)->update([$campo => $detalle]);

            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'DatosSubjetivos':
                    case 'DatosObjetivos':
                        $msm = 'Registro Exitoso';
                        break;
                    default:
                        $msm = 'Registro Exitoso'; // Agrega casos adicionales si es necesario
                        break;
                }

                return response()->json(['success' => true, 'message' => $msm]);
            } else {
                return response()->json(['error' => true, 'message' => 'Ocurrió un error al actualizar, inténtelo más tarde']);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'Ocurrió un error al actualizar, inténtelo más tarde', 'details' => $e->getMessage()]);
        }
    }



    // public function saveupdateEnfNotasDiagnosticos($rpta)
    // {
    //     $data = json_decode($rpta);
    //     $idnota = $data->idnota;
    //     $detalle = $data->detalle;
    //     $idnotadiagnostico = $data->ididnotadiagnostio;
    //     try {
    //         if (empty($idnotadiagnostico)) { // add
    //             date_default_timezone_set('America/Lima');
    //             $notaDiagnostico = NotaDiagnostico::create([
    //                 'IdNota' => $idnota,
    //                 // 'FechaRegistro' => now(),
    //                 'FechaRegistro' => Carbon::create(now())->format('d/m/Y'),
    //                 'Descripcion' => $detalle,
    //             ]);
    //             return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaDiagnostico->getKey()]);
    //         } else { // edit
    //             $notaDiagnostico = NotaDiagnostico::find($idnotadiagnostico);
    //             if ($notaDiagnostico) {
    //                 $notaDiagnostico->update([
    //                     'IdNota' => $idnota,
    //                     'Descripcion' => $detalle,
    //                 ]);
    //                 return response()->json(['msms' => 'success', 'message' => 'actualizado']);
    //             } else {
    //                 return response()->json(['msms' => 'error', 'message' => 'No se encontró el diagnóstico para actualizar']);
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    //     }
    // }
    public function saveupdateEnfNotasDiagnosticos(Request $request)
    {
        $idnota = $request->input('idnota');
        $detalle = $request->input('detalle');
        $idnotadiagnostico = $request->input('ididnotadiagnostico');

        try {
            if (empty($idnotadiagnostico)) { // Crear nuevo registro
                date_default_timezone_set('America/Lima');
                $notaDiagnostico = NotaDiagnostico::create([
                    'IdNota' => $idnota,
                    'FechaRegistro' => Carbon::now()->format('d/m/Y'), // Utilizar Carbon para obtener la fecha actual formateada
                    'Descripcion' => $detalle,
                ]);

                return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaDiagnostico->getKey()]);
            } else { // Actualizar registro existente
                $notaDiagnostico = NotaDiagnostico::find($idnotadiagnostico);

                if ($notaDiagnostico) {
                    $notaDiagnostico->update([
                        'IdNota' => $idnota,
                        'Descripcion' => $detalle,
                    ]);

                    return response()->json(['msms' => 'success', 'message' => 'actualizado']);
                } else {
                    return response()->json(['msms' => 'error', 'message' => 'No se encontró el diagnóstico para actualizar']);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    public function saveupdateEnfNotasPlan(Request $request)
    {
        $idnota = $request->input('idnota');
        $detalle = $request->input('detalle');
        $idnotaplan = $request->input('idnotaplann');

        try {
            if (empty($idnotaplan)) { // Crear nuevo registro
                date_default_timezone_set('America/Lima');
                $notaPlan = NotaPlan::create([
                    'IdNota' => $idnota,
                    'FechaRegistro' => Carbon::now()->format('d/m/Y'), // Utilizar Carbon para obtener la fecha actual formateada
                    'Descripcion' => $detalle,
                ]);

                return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaPlan->getKey()]);
            } else { // Actualizar registro existente
                $notaPlan = NotaPlan::find($idnotaplan);

                if ($notaPlan) {
                    $notaPlan->update([
                        'IdNota' => $idnota,
                        'Descripcion' => $detalle,
                    ]);

                    return response()->json(['msms' => 'success', 'message' => 'actualizado']);
                } else {
                    return response()->json(['msms' => 'error', 'message' => 'No se encontró el diagnóstico para actualizar']);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }


    // public function saveupdateEnfNotasPlan($rpta)
    // {
    //     $data = json_decode($rpta);
    //     $idnota = $data->idnota;
    //     $detalle = $data->detalle;
    //     $idnotaplan = $data->idnotaplann;
    //     try {
    //         if (empty($idnotaplan)) { // add
    //             NotaPlan::create([
    //                 'IdNota' => $idnota,
    //                 // 'FechaRegistro' => now(),
    //                 'FechaRegistro' => Carbon::create(now())->format('d/m/Y'),
    //                 'Descripcion' => $detalle,
    //             ]);
    //             return response()->json(['msms' => 'success', 'message' => 'registrado']);
    //         } else { // edit
    //             $notaPlan = NotaPlan::find($idnotaplan);
    //             if ($notaPlan) {
    //                 $notaPlan->update([
    //                     'IdNota' => $idnota,
    //                     'Descripcion' => $detalle,
    //                 ]);
    //                 return response()->json(['msms' => 'success', 'message' => 'actualizado']);
    //             } else {
    //                 return response()->json(['msms' => 'error', 'message' => 'No se encontró el diagnóstico para actualizar']);
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    //     }
    // }

    // public function saveupdateEnfNotasIntervencion($rpta)
    // {
    //     $data = json_decode($rpta);
    //     $idnota = $data->idnota;

    //     $detalle = $data->detalle;
    //     $fecha = $data->fecha;
    //     $hora = $data->hora;
    //     $idnotaintervencion = $data->idnotaintervencionn;
    //     try {
    //         $fechahoraregistro = $fecha . ' ' . $hora;
    //         if (empty($idnotaintervencion)) { // add
    //             NotaIntervencion::create([
    //                 'IdNota' => $idnota,
    //                 // 'FechaRegistro' => $fechahoraregistro,
    //                 'FechaRegistro' => Carbon::create($fechahoraregistro)->format('d/m/Y H:i:s'),
    //                 'Descripcion' => $detalle,
    //             ]);
    //             return response()->json(['msms' => 'success', 'message' => 'registrado']);
    //         } else { // edit
    //             $notaIntervencion = NotaIntervencion::find($idnotaintervencion);
    //             if ($notaIntervencion) {
    //                 $notaIntervencion->update([
    //                     'IdNota' => $idnota,
    //                     'Descripcion' => $detalle,
    //                     'FechaRegistro' => Carbon::create()->format('d/m/Y'),
    //                     // 'FechaRegistro' => $fecha,
    //                 ]);
    //                 return response()->json(['msms' => 'success', 'message' => 'actualizado']);
    //             } else {
    //                 return response()->json(['msms' => 'error', 'message' => 'No se encontró el diagnóstico para actualizar']);
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    //     }
    // }
    public function saveupdateEnfNotasIntervencion(Request $request)
    {
        $idnota = $request->input('idnota');
        $detalle = $request->input('detalle');
        $fecha = $request->input('fecha');
        $hora = $request->input('hora');
        $idnotaintervencion = $request->input('idnotaintervencion');

        try {
            $fechahoraregistro = Carbon::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);

            if (empty($idnotaintervencion)) { // Crear nuevo registro
                NotaIntervencion::create([
                    'IdNota' => $idnota,
                    'FechaRegistro' => $fechahoraregistro->format('d/m/Y H:i:s'),
                    'Descripcion' => $detalle,
                ]);

                return response()->json(['msms' => 'success', 'message' => 'registrado']);
            } else { // Actualizar registro existente
                $notaIntervencion = NotaIntervencion::find($idnotaintervencion);

                if ($notaIntervencion) {
                    $notaIntervencion->update([
                        'IdNota' => $idnota,
                        'Descripcion' => $detalle,
                        'FechaRegistro' => $fechahoraregistro->format('d/m/Y H:i:s'),
                    ]);

                    return response()->json(['msms' => 'success', 'message' => 'actualizado']);
                } else {
                    return response()->json(['msms' => 'error', 'message' => 'No se encontró la intervención para actualizar']);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }


 
    // public function saveupdateEnfNotasEvaluacion($rpta)
    // {
    //     $data = json_decode($rpta);
    //     $idnota = $data->idnota;
    //     $detalle = $data->detalle;
    //     $fecha = $data->fecha;
    //     $hora = $data->hora;
    //     $idnotaevaluacion = $data->idnotaevaluacionn;
    //     try {
    //         $fechahoraregistro = $fecha . ' ' . $hora;
    //         if (empty($idnotaevaluacion)) { // add
    //             NotaEvaluacion::create([
    //                 'IdNota' => $idnota,
    //                 'Descripcion' => $detalle,
    //                 // 'FechaRegistro' => $fechahoraregistro,
    //                 'FechaRegistro' => Carbon::create($fechahoraregistro)->format('d/m/Y H:i:s'),
    //             ]);
    //             return response()->json(['msms' => 'success', 'message' => 'registrado']);
    //         } else { // edit
    //             // Aquí deberías implementar la lógica para la edición
    //             $notaEvaluacion = NotaEvaluacion::find($idnotaevaluacion);
    //             if ($notaEvaluacion) {
    //                 $notaEvaluacion->update([
    //                     'IdNota' => $idnota,
    //                     'Descripcion' => $detalle,
    //                     'FechaRegistro' => Carbon::create($fecha)->format('d/m/Y H:i:s'),
    //                     // 'FechaRegistro' => $fecha,
    //                 ]);
    //                 return response()->json(['msms' => 'success', 'message' => 'actualizado']);
    //             } else {
    //                 return response()->json(['msms' => 'error', 'message' => 'No se encontró el diagnóstico para actualizar']);
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    //     }
    // }
    public function saveupdateEnfNotasEvaluacion(Request $request)
{
    $idnota = $request->input('idnota');
    $detalle = $request->input('detalle');
    $fecha = $request->input('fecha');
    $hora = $request->input('hora');
    $idnotaevaluacion = $request->input('idnotaevaluacion');

    try {
        $fechahoraregistro = Carbon::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);

        if (empty($idnotaevaluacion)) { // Crear nuevo registro
            NotaEvaluacion::create([
                'IdNota' => $idnota,
                'Descripcion' => $detalle,
                'FechaRegistro' => $fechahoraregistro->format('d/m/Y H:i:s'),
            ]);

            return response()->json(['msms' => 'success', 'message' => 'registrado']);
        } else { // Actualizar registro existente
            $notaEvaluacion = NotaEvaluacion::find($idnotaevaluacion);

            if ($notaEvaluacion) {
                $notaEvaluacion->update([
                    'IdNota' => $idnota,
                    'Descripcion' => $detalle,
                    'FechaRegistro' => $fechahoraregistro->format('d/m/Y H:i:s'),
                ]);

                return response()->json(['msms' => 'success', 'message' => 'actualizado']);
            } else {
                return response()->json(['msms' => 'error', 'message' => 'No se encontró la evaluación para actualizar']);
            }
        }
    } catch (\Exception $e) {
        return response()->json(['msms' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
}

    public function saveupdateEnfNotasEvaluaciones(NotaEnfermeriaRequest $request)
    {
        try {
            // dd($request->all());
            // Buscar la nota de evaluación por idnota
            $fechahoraapertura =  $request->fecha . ' ' . $request->hora;
            $notaEvaluacion = NotaEvaluacion::where('idnotaevalucion', $request->idnotaevalucion)->first();
            if (!$notaEvaluacion) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de evaluación no encontrada'], 404);
            }
            // Actualizar los detalles de la nota de evaluación
            $notaEvaluacion->Descripcion = $request->descripcion;
            $notaEvaluacion->FechaRegistro = $fechahoraapertura;
            // $notaEvaluacion->FechaRegistro = $fechahoraapertura ? Carbon::create($fechahoraapertura)->format('d/m/Y H:i:s') : null;

            $notaEvaluacion->save();
            // dd($notaEvaluacion);
            return response()->json(['msms' => 'success', 'message' => 'Nota de evaluación actualizada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error al actualizar la nota de evaluación', 'error' => $e->getMessage()], 500);
        }
    }
    public function saveupdateEnfNotasIntervenciones(NotaEnfermeriaRequest $request)
    {
        try {
           // dd($request->all());
            // Buscar la nota de evaluación por idnota
            $fechahoraapertura =  $request->fecha . ' ' . $request->hora;
            $notaIntervencion = NotaIntervencion::where('idnotaintervencion', $request->idnotaintervencion)->first();
            if (!$notaIntervencion) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de Intervención no encontrada'], 404);
            }
            // Actualizar los detalles de la nota de evaluación
            $notaIntervencion->Descripcion = $request->descripcion;
            $notaIntervencion->FechaRegistro = $fechahoraapertura;
            // $notaIntervencion->FechaRegistro = $fechahoraapertura ? Carbon::create($fechahoraapertura)->format('d/m/Y H:i:s') : null;

            $notaIntervencion->save();
            // dd($notaEvaluacion);
            return response()->json(['msms' => 'success', 'message' => 'Nota de evaluación actualizada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error al actualizar la nota de evaluación', 'error' => $e->getMessage()], 500);
        }
    }
    public function saveupdateEnfNotasPlanes(NotaEnfermeriaRequest $request)
    {
        try {
            // Buscar la nota de evaluación por idnota
            $notaPlan = NotaPlan::where('idnotaplan', $request->idnotaplan)->first();
            if (!$notaPlan) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de Intervención no encontrada'], 404);
            }
            // Actualizar los detalles de la nota de evaluación
            $notaPlan->Descripcion = $request->descripcion;
            $notaPlan->save();
            // dd($notaEvaluacion);
            return response()->json(['msms' => 'success', 'message' => 'Nota de evaluación actualizada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error al actualizar la nota de evaluación', 'error' => $e->getMessage()], 500);
        }
    }
    public function saveupdateEnfNotasDiagnosti(NotaEnfermeriaRequest $request)
    {
        try {

            // Buscar la nota de evaluación por idnota
            $notaDiagn = NotaDiagnostico::where('idnotadiagnostico', $request->idnotadiagnostico)->first();
            if (!$notaDiagn) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de Intervención no encontrada'], 404);
            }
            // Actualizar los detalles de la nota de evaluación
            $notaDiagn->Descripcion = $request->descripcion;
            $notaDiagn->save();
            // dd($notaEvaluacion);
            return response()->json(['msms' => 'success', 'message' => 'Nota de evaluación actualizada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error al actualizar la nota de evaluación', 'error' => $e->getMessage()], 500);
        }
    }
    public function destroyAnalisis(NotaEnfermeriaRequest $request)
    {
        // Start the transaction
        DB::beginTransaction();
        try {
            $notaDiagn = NotaDiagnostico::where('idnotadiagnostico', $request->idnotadiagnostico)->first();
            // Check if the record exists
            if ($notaDiagn) {
                // Delete the record
                $notaDiagn->delete();
                // Commit the transaction
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                // Throw an exception if the record does not exist
                throw new \Exception("El registro con ID {$request->idnotadiagnostico} no existe.");
            }
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();
            // Return a JSON response with the error message
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function destroyPlan(NotaEnfermeriaRequest $request)
    {
        // Start the transaction
        DB::beginTransaction();
        try {
            // Fetch the record to be deleted
            $notaPlan = NotaPlan::where('idnotaplan', $request->idnotaplan)->first();
            // Check if the record exists
            if ($notaPlan) {
                // Delete the record
                $notaPlan->delete();
                // Commit the transaction
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                // Throw an exception if the record does not exist
                throw new \Exception("El registro con ID {$request->idnotaplan} no existe.");
            }
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Return a JSON response with the error message
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function destroyIntervencion(NotaEnfermeriaRequest $request)
    {
        // Start the transaction
        DB::beginTransaction();
        try {
            // Fetch the record to be deleted
            $notaInterv = NotaIntervencion::where('idnotaintervencion', $request->idnotaintervencion)->first();
            // Check if the record exists
            if ($notaInterv) {
                // Delete the record
                $notaInterv->delete();
                // Commit the transaction
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                // Throw an exception if the record does not exist
                throw new \Exception("El registro con ID {$request->idnotaintervencion} no existe.");
            }
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();
            // Return a JSON response with the error message
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function destroyEvalucion(NotaEnfermeriaRequest $request)
    {
        // Start the transaction
        DB::beginTransaction();
        try {
            // Fetch the record to be deleted
            $notaEva = NotaEvaluacion::where('idnotaevalucion', $request->idnotaevalucion)->first();

            // Check if the record exists
            if ($notaEva) {
                // Delete the record
                $notaEva->delete();
                // Commit the transaction
                DB::commit();

                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                // Throw an exception if the record does not exist
                throw new \Exception("El registro con ID {$request->idnotaevalucion} no existe.");
            }
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Return a JSON response with the error message
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function get_nombre_paciente($id)
    {
        $atenciones = Atencion::with('paciente')->where('IdAtencion', $id)->get();
        return response()->json($atenciones);
    }
 
    public function getMetaEnfermeroForm($request)
    {
        // $data['tipoSubsectorOptions'] = Subsector::displaySelect();
        $data['ApellidoPaetrno'] = Empleado::displaySelect();
        // $data['distritos'] = Distritos::displaySelect();
        // $data['provincias'] = Provincias::displaySelect();
        // $data['departamentos'] = Departamentos::displaySelect();
        return response()->json($data);
    }

        
}
