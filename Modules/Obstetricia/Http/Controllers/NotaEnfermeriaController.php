<?php

namespace Modules\Obstetricia\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use Illuminate\Support\Facades\Auth;
use Modules\Obstetricia\Models\NotaPlan;
use Illuminate\Support\Facades\Validator;
use Modules\Obstetricia\Models\Anamnesis;
use Modules\Obstetricia\Models\Objetivos;
use Modules\Obstetricia\Models\NotaEnfermeria;
use Modules\Obstetricia\Models\NotaEvaluacion;
use Modules\Obstetricia\Models\NotaDiagnostico;
use Modules\Obstetricia\Models\NotaIntervencion;
use Modules\Obstetricia\Http\Requests\NotaEnfermeriaRequest;
use Modules\Obstetricia\Http\Requests\NotaEnfermeria2Request;
use Modules\Obstetricia\Http\Resources\NotaEnfermeriaResource;

class NotaEnfermeriaController extends Controller
{

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $data = NotaEnfermeria::whereIn('IdAtencion', [$request->IdAtencion, $request->IdEmerHosp])
            ->orderBy('FechaApertura', 'DESC')
            ->orderBy('Estado', 'ASC')
            ->get();
        return NotaEnfermeriaResource::collection($data);
    }

    public function store(NotaEnfermeria2Request  $request)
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

    public function obtenerultimafecha_apertura($idAtencion)
    {
        // Verifica si se pasó el IdAtencion
        // if (is_null($idAtencion)) {
        //     return response()->json(['error' => 'IdAtencion no está definido.'], 400);
        // }

        $IdcuentaatencionE = DB::connection('sigh')->table('AtencionesEmerHosp')
            ->where('IdcuentaatencionH', $idAtencion)
            ->value('IdcuentaatencionE');
        $valor = $IdcuentaatencionE !== null ? $IdcuentaatencionE : $idAtencion;
        $notaDiag = NotaEnfermeria::where('idAtencion', $valor)
            ->orderBy('FechaCierre', 'desc')
            ->first();
        if (!$notaDiag) {
            return response()->json(['message' => 'No hay notas de obstetricia previas. Puede crear una nueva nota.'], 200);
        }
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

    public function obtenerNotaEnfermeria($idAtencion)
    {
        if (is_null($idAtencion)) {
            return response()->json(['error' => 'IdAtencion no está definido.'], 400);
        }
        $nota = NotaEnfermeria::where('IdNota', $idAtencion)
            ->orderBy('FechaApertura', 'desc')
            ->first();

        if (!$nota) {
            return response()->json(['message' => 'No se encontraron notas de enfermería.'], 404);
        }
        return response()->json($nota);
    }

    public function obtenerfechainter($idAtencion)
    {
        if (is_null($idAtencion)) {
            return response()->json(['error' => 'El idNota no está definido.'], 400);
        }
        $notaEnfermeria = NotaEnfermeria::where('IdNota', $idAtencion)->first();
        if (!$notaEnfermeria) {
            return response()->json(['message' => 'No se encontró la atención en la tabla EnfNotas.'], 404);
        }
        $idNota = $notaEnfermeria->IdNota;
        $ultimaIntervencion = NotaIntervencion::where('IdNota', $idNota)
            ->orderBy('FechaRegistro', 'desc')
            ->first();
        // if (!$ultimaIntervencion) {
        //     return response()->json([
        //         'message' => 'No se encontró ninguna intervención asociada a esta atención.',
        //     ], 404);
        // }
        return response()->json([
            'IdNota' => $idAtencion,
            'FechaRegistro' => $ultimaIntervencion !== null ? $ultimaIntervencion->FechaRegistro : '',
        ]);
    }

    public function obtenerfechaEvol($idAtencion)
    {
        if (is_null($idAtencion)) {
            return response()->json(['error' => 'El idNota no está definido.'], 400);
        }
        $notaEnfermeria = NotaEnfermeria::where('IdNota', $idAtencion)->first();
        if (!$notaEnfermeria) {
            return response()->json(['message' => 'No se encontró la atención en la tabla EnfNotas.'], 404);
        }
        $idNota = $notaEnfermeria->IdNota;
        $ultimaIntervencion = NotaEvaluacion::where('IdNota', $idNota)
            ->orderBy('FechaRegistro', 'desc')
            ->first();
        // if (!$ultimaIntervencion) {
        //     return response()->json([
        //         'message' => 'No se encontró ninguna evaluacion asociada a esta atención.',
        //     ], 404);
        // }
        return response()->json([
            'IdNota' => $idAtencion,
            'FechaRegistro' => $ultimaIntervencion  !== null ? $ultimaIntervencion->FechaRegistro : '',
        ]);
    }

    public function cerrarestadonota(Request $request)
    {
        $id = $request->input('idnota');
        $fecha = $request->input('FechaApertura');
        $hora = $request->input('HoraApertura');
        $idmedico = $request->input('IdMedico');
        $notaEnfermeria = NotaEnfermeria::find($id);
        if (!$notaEnfermeria) {
            return response()->json(['success' => false, 'message' => "Nota no encontrada."]);
        }
        if ($notaEnfermeria->Estado == 1) {
            $fechacierre = $fecha . ' ' . $hora;
            $notaEnfermeria->FechaCierre = Carbon::parse($fechacierre); // Actualizamos la fecha y hora de cierre
        } else {
            $fechacierre = $fecha . ' ' . $hora;
            $notaEnfermeria->FechaCierre = Carbon::parse($fechacierre);
            $notaEnfermeria->Estado = 1; // Cambiar a estado cerrado
        }
        $notaEnfermeria->IdMedico = $idmedico;
        $notaEnfermeria->save();
        return response()->json(['success' => true, 'message' => "Nota cerrada correctamente"]);
    }

    public function eliminarnota(NotaEnfermeria $NotaEnfermeria, $id)
    {
        DB::table('ObsNotas')->where('IdNota', $id)->delete();
        return response()->json(['success' => true, 'message' => "Nota eliminada correctamente"]);
    }




    public function saveupdateEnfNotasDiagnosticos(Request $request)
    {
        $idnota = $request->input('idnota');
        $detalle = $request->input('detalle');
        $idnotadiagnostico = $request->input('ididnotadiagnostico');
        try {
            if (empty($idnotadiagnostico)) {
                date_default_timezone_set('America/Lima');
                $notaDiagnostico = NotaDiagnostico::create([
                    'IdNota' => $idnota,
                    'FechaRegistro' => Carbon::now()->format('d/m/Y'),
                    'Descripcion' => $detalle,
                ]);

                return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaDiagnostico->getKey()]);
            } else {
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
            if (empty($idnotaplan)) {
                date_default_timezone_set('America/Lima');
                $notaPlan = NotaPlan::create([
                    'IdNota' => $idnota,
                    'FechaRegistro' => Carbon::now()->format('d/m/Y'),
                    'Descripcion' => $detalle,
                ]);
                return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaPlan->getKey()]);
            } else {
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
    public function updatenotadatossubjetivossnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaEnfermeria::where('IdNota', $id)->update([$campo => $detalle, 'FechaCierre' => null]);
            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'DatosSubjetivos':
                    case 'DatosObjetivos':
                        $msm = 'Registro Exitoso';
                        break;
                    default:
                        $msm = 'Registro Exitoso';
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

    public function saveupdateEnfNotasIntervencion(Request $request)
    {
        $idnota = $request->input('idnota');
        $detalle = $request->input('detalle');
        $fecha = $request->input('fecha');
        $hora = $request->input('hora');
        $idnotaintervencion = $request->input('idnotaintervencion');
        try {
            $fechahoraregistro = Carbon::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);
            if (empty($idnotaintervencion)) {
                $notaIntervencion = NotaIntervencion::create([
                    'IdNota' => $idnota,
                    'FechaRegistro' => $fechahoraregistro->format('d/m/Y H:i:s'),
                    'Descripcion' => $detalle,
                ]);

                return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaIntervencion->IdNotaIntervencion]);
            } else {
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
    public function saveupdateEnfNotasEvaluacion(Request $request)
    {
        $idnota = $request->input('idnota');
        $detalle = $request->input('detalle');
        $fecha = $request->input('fecha');
        $hora = $request->input('hora');
        $idnotaevaluacion = $request->input('idnotaevaluacion');
        try {
            $fechahoraregistro = Carbon::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);
            if (empty($idnotaevaluacion)) {
                $notaEvaluacion =  NotaEvaluacion::create([
                    'IdNota' => $idnota,
                    'Descripcion' => $detalle,
                    'FechaRegistro' => $fechahoraregistro->format('d/m/Y H:i:s'),
                ]);

                return response()->json(['msms' => 'success', 'message' => 'registrado', 'id' => $notaEvaluacion->IdNotaEvalucion]);
            } else {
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
            $fechahoraapertura =  $request->fecha . ' ' . $request->hora;
            $notaEvaluacion = NotaEvaluacion::where('idnotaevalucion', $request->idnotaevalucion)->first();
            if (!$notaEvaluacion) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de evaluación no encontrada'], 404);
            }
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
            $fechahoraapertura =  $request->fecha . ' ' . $request->hora;
            $notaIntervencion = NotaIntervencion::where('idnotaintervencion', $request->idnotaintervencion)->first();
            if (!$notaIntervencion) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de Intervención no encontrada'], 404);
            }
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
            $notaPlan = NotaPlan::where('idnotaplan', $request->idnotaplan)->first();
            if (!$notaPlan) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de Intervención no encontrada'], 404);
            }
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
            $notaDiagn = NotaDiagnostico::where('idnotadiagnostico', $request->idnotadiagnostico)->first();
            if (!$notaDiagn) {
                return response()->json(['msms' => 'error', 'message' => 'Nota de Intervención no encontrada'], 404);
            }
            $notaDiagn->Descripcion = $request->descripcion;
            $notaDiagn->save();
            return response()->json(['msms' => 'success', 'message' => 'Nota de evaluación actualizada correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['msms' => 'error', 'message' => 'Error al actualizar la nota de evaluación', 'error' => $e->getMessage()], 500);
        }
    }
    public function destroyAnalisis(NotaEnfermeriaRequest $request)
    {
        DB::beginTransaction();
        try {
            $notaDiagn = NotaDiagnostico::where('idnotadiagnostico', $request->idnotadiagnostico)->first();
            if ($notaDiagn) {
                $notaDiagn->delete();
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                throw new \Exception("El registro con ID {$request->idnotadiagnostico} no existe.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function destroyPlan(NotaEnfermeriaRequest $request)
    {
        DB::beginTransaction();
        try {
            $notaPlan = NotaPlan::where('idnotaplan', $request->idnotaplan)->first();
            if ($notaPlan) {
                $notaPlan->delete();
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                throw new \Exception("El registro con ID {$request->idnotaplan} no existe.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function destroyIntervencion(NotaEnfermeriaRequest $request)
    {
        DB::beginTransaction();
        try {
            $notaInterv = NotaIntervencion::where('idnotaintervencion', $request->idnotaintervencion)->first();
            if ($notaInterv) {
                $notaInterv->delete();
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                throw new \Exception("El registro con ID {$request->idnotaintervencion} no existe.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function destroyEvalucion(NotaEnfermeriaRequest $request)
    {
        DB::beginTransaction();
        try {
            $notaEva = NotaEvaluacion::where('idnotaevalucion', $request->idnotaevalucion)->first();
            if ($notaEva) {
                $notaEva->delete();
                DB::commit();
                return response()->json(['response' => 'success', 'message' => 'Registro eliminado correctamente']);
            } else {
                throw new \Exception("El registro con ID {$request->idnotaevalucion} no existe.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function get_nombre_paciente($id)
    {
        $atenciones = Atencion::with('paciente')->where('IdAtencion', $id)->get();
        return response()->json($atenciones);
    }
    public function get_nombre_servicio($id)
    {
        $atencion = Atencion::with('estanciaActual.servicio') // 👈 carga estanciaActual y servicio
            ->where('IdAtencion', $id)
            ->first();

        if (!$atencion || !$atencion->estanciaActual || !$atencion->estanciaActual->servicio) {
            return response()->json(['Nombre' => null], 404);
        }

        return response()->json([
            'Nombre' => $atencion->estanciaActual->servicio->Nombre
        ]);
    }

    public function get_nombre_usuario()
    {
        // Obtener el usuario autenticado
        $usuario = Auth::user();

        if ($usuario) {
            // Concatenar los datos del usuario (apellido paterno, apellido materno, y primer nombre)
            $nombreCompleto = $usuario->Nombres . ' ' . $usuario->ApellidoPaterno . ' ' . $usuario->ApellidoMaterno;

            // Retornar el nombre completo concatenado
            return response()->json([
                'nombreCompleto' => $nombreCompleto
            ]);
        } else {
            // Si no hay usuario autenticado, retornar un error
            return response()->json(['error' => 'No hay usuario autenticado'], 404);
        }
    }

    public function getMetaEnfermeroForm($request)
    {
        $data['ApellidoPaetrno'] = Empleado::displaySelect();
        return response()->json($data);
    }

    // public function saveAnamnesis(Request $request)
    // {
    //     //condicionMaterna===0  --->Paciente Gestante
    //     //condicionMaterna===1  --->Paciente PUERPERA
    //     //condicionMaterna===2  --->Paciente no Gestante
    //     $condicionMaterna = $request->condicionMaterna;
    //     $anamnesis =   Anamnesis::where('IdNota', $request->IdNota)->first();
    //     // $anamnesis = NotaEnfermeria::where('IdNota', $request->IdNota)->first();
    //     if (!$anamnesis) {
    //         $anamnesis = new Anamnesis();
    //         $anamnesis->IdNota = $request->IdNota;
    //     }
    //     if ($condicionMaterna === 0) {
    //         $data = $request->Gestante;
    //         $anamnesis->AlergiaMedicamentos = $data['AlergiaMedicamentos'];
    //         $anamnesis->AntecedentesObstetricosImportantes = $data['AntecedentesObstetricosImportantes'];
    //         $anamnesis->AntecedentesPatologicos = $data['AntecedentesPatologicos'];
    //         $anamnesis->EdadGestacionalDias = $data['EdadGestacionalDias'];
    //         $anamnesis->EdadGestacionalSemanas = $data['EdadGestacionalSemanas'];
    //         $anamnesis->Establecimiento = $data['Establecimiento'];
    //         // $anamnesis->FechaProbableParto = $data['FechaProbableParto'];
    //         // $anamnesis->FechaUltimaMenstruacion = $data['FechaUltimaMenstruacion'];
    //         $anamnesis->FechaUltimaMenstruacion = Carbon::parse($data['FechaUltimaMenstruacion'])->format('d-m-Y');
    //         $anamnesis->FechaProbableParto = Carbon::parse($data['FechaProbableParto'])->format('d-m-Y');
    //         $anamnesis->MotivoIngreso = $data['MotivoIngreso'];
    //         $anamnesis->NroAPN = $data['NroAPN'];
    //         $anamnesis->NroCesareas = $data['NroCesareas'];
    //         $anamnesis->NroPartos = $data['NroPartos'];
    //         $anamnesis->G = $data['G'];
    //         $anamnesis->Paridad = $data['Paridad'];
    //         $anamnesis->condicionMaterna = $condicionMaterna;
    //     }
    //     if ($condicionMaterna === 1) {
    //         $data = $request->Puerpera;
    //         $anamnesis->AlergiaMedicamentos = $data['AlergiaMedicamentos'];
    //         $anamnesis->AntecedentesObstetricosImportantes = $data['AntecedentesObstetricosImportantes'];
    //         $anamnesis->AntecedentesPatologicos = $data['AntecedentesPatologicos'];
    //         // $anamnesis->Cesarea = $data['Cesarea'];
    //         $anamnesis->Dismenorrea = $data['Dismenorrea'];
    //         $anamnesis->Dispareunia = $data['Dispareunia'];
    //         $anamnesis->EvolucionObstetrica = $data['EvolucionObstetrica'];
    //         $anamnesis->NroCesareas = $data['NroCesareas'];
    //       //  $anamnesis->FechaUltimaParto = $data['FechaUltimaParto'];
    //         $anamnesis->FechaUltimaParto =Carbon::parse($data['FechaUltimaParto'])->format('d-m-Y');
    //         $anamnesis->DescripcionPAP = $data['DescripcionPAP'];
    //         // $anamnesis->FUP = $data['FUP'];
    //         $anamnesis->G = $data['G'];
    //         $anamnesis->Menarquia = $data['Menarquia'];
    //     //    $anamnesis->PAP = $data['PAP'];
    //         $anamnesis->PAP = Carbon::parse($data['PAP'])->format('d-m-Y');
    //         $anamnesis->Paridad = $data['Paridad'];
    //         $anamnesis->RC = $data['RC'];
    //         $anamnesis->condicionMaterna = $condicionMaterna;
    //     }

    //     if ($condicionMaterna === 2) {
    //         $data = $request->NoGestante;
    //         $anamnesis->AlergiaMedicamentos = $data['AlergiaMedicamentos'];
    //         //   $anamnesis->Cesarea = $data['Cesarea'];
    //         $anamnesis->Dismenorrea = $data['Dismenorrea'];
    //         $anamnesis->Dispareunia = $data['Dispareunia'];
    //         //   $anamnesis->FUR = $data['FUR'];
    //         $anamnesis->G = $data['G'];
    //         $anamnesis->Menarquia = $data['Menarquia'];
    //        // $anamnesis->PAP = $data['PAP'];
    //         $anamnesis->PAP = Carbon::parse($data['PAP'])->format('d-m-Y');
    //         $anamnesis->Paridad = $data['Paridad'];
    //         $anamnesis->RC = $data['RC'];
    //         $anamnesis->EvolucionObstetrica = $data['EvolucionObstetrica'];
    //         $anamnesis->AntecedentesObstetricosImportantes = $data['AntecedentesObstetricosImportantes'];
    //         $anamnesis->AntecedentesPatologicos = $data['AntecedentesPatologicos'];
    //         $anamnesis->FechaUltimaMenstruacion = Carbon::parse($data['FechaUltimaMenstruacion'])->format('d-m-Y');
    //         $anamnesis->NroCesareas = $data['NroCesareas'];
    //         $anamnesis->DescripcionPAP = $data['DescripcionPAP'];
    //         $anamnesis->condicionMaterna = $condicionMaterna;
    //     }
    //     $anamnesis->save();
    // }
    public function saveAnamnesis(Request $request)
    {
        DB::beginTransaction();
        try {
            $condicionMaterna = $request->condicionMaterna;
            $anamnesis = Anamnesis::where('IdNota', $request->IdNota)->first();

            if (!$anamnesis) {
                $anamnesis = new Anamnesis();
                $anamnesis->IdNota = $request->IdNota;
            }

            if ($condicionMaterna === 0) {
                $data = $request->Gestante;
                $anamnesis->AlergiaMedicamentos = $data['AlergiaMedicamentos'];
                $anamnesis->AntecedentesObstetricosImportantes = $data['AntecedentesObstetricosImportantes'];
                $anamnesis->AntecedentesPatologicos = $data['AntecedentesPatologicos'];
                $anamnesis->EdadGestacionalDias = $data['EdadGestacionalDias'];
                $anamnesis->EdadGestacionalSemanas = $data['EdadGestacionalSemanas'];
                $anamnesis->Establecimiento = $data['Establecimiento'];
                $anamnesis->FechaUltimaMenstruacion = Carbon::parse($data['FechaUltimaMenstruacion'])->format('Y-m-d');
                $anamnesis->FechaProbableParto = Carbon::parse($data['FechaProbableParto'])->format('Y-m-d');
                $anamnesis->MotivoIngreso = $data['MotivoIngreso'];
                $anamnesis->NroAPN = $data['NroAPN'];
                $anamnesis->NroCesareas = $data['NroCesareas'];
                $anamnesis->NroPartos = $data['NroPartos'];
                $anamnesis->G = $data['G'];
                $anamnesis->Paridad = $data['Paridad'];
                $anamnesis->condicionMaterna = $condicionMaterna;
            }

            if ($condicionMaterna === 1) {
                $data = $request->Puerpera;
                $anamnesis->AlergiaMedicamentos = $data['AlergiaMedicamentos'];
                $anamnesis->AntecedentesObstetricosImportantes = $data['AntecedentesObstetricosImportantes'];
                $anamnesis->AntecedentesPatologicos = $data['AntecedentesPatologicos'];
                $anamnesis->Dismenorrea = $data['Dismenorrea'];
                $anamnesis->Dispareunia = $data['Dispareunia'];
                $anamnesis->EvolucionObstetrica = $data['EvolucionObstetrica'];
                $anamnesis->NroCesareas = $data['NroCesareas'];
                $anamnesis->FechaUltimaParto = Carbon::parse($data['FechaUltimaParto'])->format('Y-m-d');
                $anamnesis->DescripcionPAP = $data['DescripcionPAP'];
                $anamnesis->G = $data['G'];
                $anamnesis->Menarquia = $data['Menarquia'];
                $anamnesis->PAP = Carbon::parse($data['PAP'])->format('Y-m-d');
                $anamnesis->Paridad = $data['Paridad'];
                $anamnesis->RC = $data['RC'];
                $anamnesis->condicionMaterna = $condicionMaterna;
            }

            if ($condicionMaterna === 2) {
                $data = $request->NoGestante;
                $anamnesis->AlergiaMedicamentos = $data['AlergiaMedicamentos'];
                $anamnesis->Dismenorrea = $data['Dismenorrea'];
                $anamnesis->Dispareunia = $data['Dispareunia'];
                $anamnesis->G = $data['G'];
                $anamnesis->Menarquia = $data['Menarquia'];
                $anamnesis->PAP = Carbon::parse($data['PAP'])->format('Y-m-d');
                $anamnesis->Paridad = $data['Paridad'];
                $anamnesis->RC = $data['RC'];
                $anamnesis->EvolucionObstetrica = $data['EvolucionObstetrica'];
                $anamnesis->AntecedentesObstetricosImportantes = $data['AntecedentesObstetricosImportantes'];
                $anamnesis->AntecedentesPatologicos = $data['AntecedentesPatologicos'];
                $anamnesis->FechaUltimaMenstruacion = Carbon::parse($data['FechaUltimaMenstruacion'])->format('Y-m-d');
                $anamnesis->NroCesareas = $data['NroCesareas'];
                $anamnesis->DescripcionPAP = $data['DescripcionPAP'];
                $anamnesis->condicionMaterna = $condicionMaterna;
            }

            $anamnesis->save();
            DB::commit();
            return response()->json($anamnesis, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function saveObjetivos(Request $request)
    {
        //condicionMaterna===0  --->Paciente Gestante
        //condicionMaterna===1  --->Paciente PUERPERA
        //condicionMaterna===2  --->Paciente no Gestant
        $condicionMaterna = $request->condicionMaterna;
        $objetivos =   Objetivos::where('IdNota', $request->IdNota)->first();
        // $anamnesis = NotaEnfermeria::where('IdNota', $request->IdNota)->first();
        if (!$objetivos) {
            $objetivos =  new Objetivos();
            $objetivos->IdNota = $request->IdNota;
        }
        if ($condicionMaterna === 0) {
            $data = $request->Gestante;
            $objetivos->EstadoGeneral = $data['EstadoGeneral'];
            $objetivos->PielMucosas = $data['PielMucosas'];
            $objetivos->Mamas = $data['Mamas'];
            $objetivos->Abdomen = $data['Abdomen'];
            $objetivos->AlturaUterina = $data['AlturaUterina'];
            $objetivos->IdGradoEncajamiento = $data['IdGradoEncajamiento'];
            $objetivos->PF = $data['PF'];
            $objetivos->SPP = $data['SPP'];
            $objetivos->FCF = $data['FCF'];
            $objetivos->MF = $data['MF'];
            $objetivos->TonoUterino = $data['TonoUterino'];
            $objetivos->DU = $data['DU'];
            $objetivos->GenitalesExternos = $data['GenitalesExternos'];
            $objetivos->Vagina = $data['Vagina'];
            $objetivos->Cervix = $data['Cervix'];
            $objetivos->Tamaño = $data['Tamaño'];
            $objetivos->Posicion = $data['Posicion'];
            $objetivos->Orificios = $data['Orificios'];
            $objetivos->Consistencia = $data['Consistencia'];
            $objetivos->Dilatacion = $data['Dilatacion'];
            $objetivos->Borramiento = $data['Borramiento'];
            $objetivos->AlturaP = $data['AlturaP'];
            $objetivos->MembranasO = $data['MembranasO'];
            $objetivos->VariedadP = $data['VariedadP'];
            $objetivos->PerdidaTM = $data['PerdidaTM'];
            $objetivos->PerdidaSV = $data['PerdidaSV'];
            $objetivos->ProlapsoCU = $data['ProlapsoCU'];
            $objetivos->IdLiquido = $data['IdLiquido'];
            $objetivos->Color = $data['Color'];
            $objetivos->IdOlor = $data['IdOlor'];
            $objetivos->IdExtremidades = $data['IdExtremidades'];
            $objetivos->Edema = $data['Edema'];
            //   $objetivos->Edema = $data['Edema'];
            $objetivos->condicionMaterna = $condicionMaterna;
        }
        $objetivos->save();
        //  Guardar los fetos si vienen en el request
        if (!empty($data['Fetos'])) {
            $objetivos->saveFetos($data['Fetos']); // 👈 Aquí llamamos al método
        }
        if ($condicionMaterna === 1) {
            $data = $request->Puerpera;
            $objetivos->EstadoGeneral = $data['EstadoGeneral'];
            $objetivos->PielMucosas = $data['PielMucosas'];
            $objetivos->Mamas = $data['Mamas'];
            $objetivos->Abdomen = $data['Abdomen'];
            $objetivos->Utero = $data['Utero'];
            $objetivos->HeridaOperatoria = $data['HeridaOperatoria'];
            $objetivos->GenitalesExternos = $data['GenitalesExternos'];
            $objetivos->IdExtremidades = $data['IdExtremidades'];
            $objetivos->Edema = $data['Edema'];
            $objetivos->condicionMaterna = $condicionMaterna;
        }

        if ($condicionMaterna === 2) {
            $data = $request->NoGestante;
            $objetivos->EstadoGeneral = $data['EstadoGeneral'];
            $objetivos->PielMucosas = $data['PielMucosas'];
            $objetivos->Mamas = $data['Mamas'];
            $objetivos->Abdomen = $data['Abdomen'];
            $objetivos->GenitalesExternos = $data['GenitalesExternos'];
            $objetivos->Vagina = $data['Vagina'];
            $objetivos->Cervix = $data['Cervix'];
            $objetivos->IdExtremidades = $data['IdExtremidades'];
            $objetivos->Observaciones = $data['Observaciones'];
            $objetivos->Edema = $data['Edema'];
            $objetivos->condicionMaterna = $condicionMaterna;
        }

        $objetivos->save();
    }
    // public function saveObjetivos(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $condicionMaterna = $request->condicionMaterna;
    //         $objetivos = Objetivos::where('IdNota', $request->IdNota)->first();

    //         if (!$objetivos) {
    //             $objetivos = new Objetivos();
    //             $objetivos->IdNota = $request->IdNota;
    //         }

    //         if ($condicionMaterna === 0) {
    //             $data = $request->Gestante;
    //             $objetivos->EstadoGeneral = $data['EstadoGeneral'];
    //             $objetivos->PielMucosas = $data['PielMucosas'];
    //             $objetivos->Mamas = $data['Mamas'];
    //             $objetivos->Abdomen = $data['Abdomen'];
    //             $objetivos->AlturaUterina = $data['AlturaUterina'];
    //             $objetivos->IdGradoEncajamiento = $data['IdGradoEncajamiento'];
    //             $objetivos->PF = $data['PF'];
    //             $objetivos->SPP = $data['SPP'];
    //             $objetivos->FCF = $data['FCF'];
    //             $objetivos->MF = $data['MF'];
    //             $objetivos->TonoUterino = $data['TonoUterino'];
    //             $objetivos->DU = $data['DU'];
    //             $objetivos->GenitalesExternos = $data['GenitalesExternos'];
    //             $objetivos->Vagina = $data['Vagina'];
    //             $objetivos->Cervix = $data['Cervix'];
    //             $objetivos->Tamaño = $data['Tamaño'];
    //             $objetivos->Posicion = $data['Posicion'];
    //             $objetivos->Orificios = $data['Orificios'];
    //             $objetivos->Consistencia = $data['Consistencia'];
    //             $objetivos->Dilatacion = $data['Dilatacion'];
    //             $objetivos->Borramiento = $data['Borramiento'];
    //             $objetivos->AlturaP = $data['AlturaP'];
    //             $objetivos->MembranasO = $data['MembranasO'];
    //             $objetivos->VariedadP = $data['VariedadP'];
    //             $objetivos->PerdidaTM = $data['PerdidaTM'];
    //             $objetivos->PerdidaSV = $data['PerdidaSV'];
    //             $objetivos->ProlapsoCU = $data['ProlapsoCU'];
    //             $objetivos->IdLiquido = $data['IdLiquido'];
    //             $objetivos->Color = $data['Color'];
    //             $objetivos->IdOlor = $data['IdOlor'];
    //             $objetivos->IdExtremidades = $data['IdExtremidades'];
    //             $objetivos->Edema = $data['Edema'];
    //             $objetivos->condicionMaterna = $condicionMaterna;
    //         }

    //         if ($condicionMaterna === 1) {
    //             $data = $request->Puerpera;
    //             $objetivos->EstadoGeneral = $data['EstadoGeneral'];
    //             $objetivos->PielMucosas = $data['PielMucosas'];
    //             $objetivos->Mamas = $data['Mamas'];
    //             $objetivos->Abdomen = $data['Abdomen'];
    //             $objetivos->Utero = $data['Utero'];
    //             $objetivos->HeridaOperatoria = $data['HeridaOperatoria'];
    //             $objetivos->GenitalesExternos = $data['GenitalesExternos'];
    //             $objetivos->IdExtremidades = $data['IdExtremidades'];
    //             $objetivos->Edema = $data['Edema'];
    //             $objetivos->condicionMaterna = $condicionMaterna;
    //         }

    //         if ($condicionMaterna === 2) {
    //             $data = $request->NoGestante;
    //             $objetivos->EstadoGeneral = $data['EstadoGeneral'];
    //             $objetivos->PielMucosas = $data['PielMucosas'];
    //             $objetivos->Mamas = $data['Mamas'];
    //             $objetivos->Abdomen = $data['Abdomen'];
    //             $objetivos->GenitalesExternos = $data['GenitalesExternos'];
    //             $objetivos->Vagina = $data['Vagina'];
    //             $objetivos->Cervix = $data['Cervix'];
    //             $objetivos->IdExtremidades = $data['IdExtremidades'];
    //             $objetivos->Observaciones = $data['Observaciones'];
    //             $objetivos->Edema = $data['Edema'];
    //             $objetivos->condicionMaterna = $condicionMaterna;
    //         }

    //         $objetivos->save();

    //         // Guardar los fetos si vienen en el request (solo en Gestante)
    //         if ($condicionMaterna === 0 && !empty($data['Fetos'])) {
    //             $objetivos->saveFetos($data['Fetos']);
    //         }

    //         DB::commit();
    //         return response()->json($objetivos, 200);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }



    // public function report(Request $request, NotaEnfermeria $reporteEnfermeria)
    // {
    //     $reporteEnfermeria->load(
    //         'anamnesis',
    //         'objetivos',
    //         'empleados',
    //     );
    //     // $reporteAnestesiologo->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
    //     $view = view('obstetricia::reports.solicitudInsumo.nota', compact('reporteEnfermeria'))->render();
    //     if ($request->format == 'html') return $view;
    //     $pdf = \App::make('snappy.pdf.wrapper');
    //     $pdf->setOption('margin-top', '30mm');
    //     $pdf->setOption('margin-left', '15mm');
    //     $pdf->setOption('margin-right', '15mm');
    //     $pdf->setOption('margin-bottom', '30mm');
    //     //$pdf->setOption('footer-left', $reporteAnestesiologo->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
    //     $pdf->setOption('footer-html', view('obstetricia::reports.solicitudInsumo.footer-enfermeria', compact('reporteEnfermeria'))->render());
    //     $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
    //     $pdf->loadHTML($view);
    //     return $pdf->inline();
    // }
    public function report(Request $request, NotaEnfermeria $reporteEnfermeria)
    {
        $reporteEnfermeria->load(
            'anamnesis',
            'objetivos',
            'empleados',
        );
        // $reporteAnestesiologo->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.solicitudInsumo.notaObstetricia', compact('reporteEnfermeria'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteAnestesiologo->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('footer-html', view('obstetricia::reports.solicitudInsumo.footer-enfermeria', compact('reporteEnfermeria'))->render());
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    public function reportprevia(Request $request, NotaEnfermeria $reportePrevia)
    {
        $reportePrevia->load(
            'anamnesis',
            'objetivos',
            'empleados',
        );
        // $reporteAnestesiologo->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('obstetricia::reports.solicitudInsumo.vistaPrevia', compact('reportePrevia'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteAnestesiologo->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        //$pdf->setOption('footer-html', view('obstetricia::reports.solicitudInsumo.footer-enfermeria', compact('reportePrevia'))->render());
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
