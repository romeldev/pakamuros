<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Support\Facades\Validator;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\NotaQuirurgico;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;

class NotaQuirurgicoController extends Controller
{

    public function index(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // Get the data with the relationship to ReporteAnestesiologo
        $data = NotaQuirurgico::whereIn('IdAtencion', [$request->IdAtencion, $request->IdEmerHosp])
            ->with(['Responsable', 'ReporteAnestesiologo'])  // Load the ReporteAnestesiologo relationship
            ->orderBy('FechaApertura', 'desc')
            ->get();

        // Format and return the data
        return NotaQuirurgicoResource::collection($data);
    }


    public function store(NotaQuirurgicoRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $notaQuirurgico = (new NotaQuirurgico())->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new NotaQuirurgicoResource($notaQuirurgico);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(NotaQuirurgico $notaQuirurgico)
    {
        return new NotaQuirurgicoResource($notaQuirurgico);
    }

    public function update(NotaQuirurgicoRequest $request, NotaQuirurgico $notaEnfermeria)
    {
        DB::connection()->beginTransaction();
        try {
            $notaEnfermeria = NotaQuirurgico::findOrFail();
            $notaEnfermeria->FechaCierre = $request->FechaCierre ?? $notaEnfermeria->FechaCierre;
            $notaEnfermeria->DatosSubjetivos = $request->DatosSubjetivos ?? $notaEnfermeria->DatosSubjetivos;
            $notaEnfermeria->DatosObjetivos = $request->DatosObjetivos ?? $notaEnfermeria->DatosObjetivos;
            $notaEnfermeria->Apreciacion = $request->Apreciacion ?? $notaEnfermeria->Apreciacion;
            $notaEnfermeria->PlanPreanestesica = $request->Apreciacion ?? $notaEnfermeria->PlanPreanestesica;
            // $notaEnfermeria->Estado = $request->Estado ?? $notaEnfermeria->Estado;
            // Guarda los cambios en la tabla 'EnfNotasDiagnosticos'
            $notaEnfermeria->save();



            DB::connection()->commit();
            return new NotaQuirurgicoResource($notaEnfermeria);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(NotaQuirurgico $notaQuirurgico)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $notaQuirurgico->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function eliminarnota(NotaQuirurgico $NotaEnfermeria, $id)
    {
        DB::table('cqx_Notas')->where('IdNota', $id)->delete();
        return response()->json(['success' => true, 'message' => "Nota eliminada correctamente"]);
    }

    public function updatenotasnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('DatosSubjetivos');
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaQuirurgico::where('IdNota', $id)->update([$campo => $detalle]);

            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'DatosSubjetivos':
                    case 'DatosObjetivos':
                    case 'Apreciacion':
                    case 'PlanPreanestesica':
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
    public function updatenotadatossubjetivossnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaQuirurgico::where('IdNota', $id)->update([$campo => $detalle, 'FechaCierre' => null]);
            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'DatosSubjetivos':
                    case 'DatosObjetivos':
                    case 'Apreciacion':
                    case 'PlanPreanestesica':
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
    public function updateapreciacionnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('Apreciacion'); // o cualquier otro campo que necesites actualizar
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaQuirurgico::where('IdNota', $id)->update([$campo => $detalle, 'FechaCierre' => null]);
            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'DatosSubjetivos':
                    case 'DatosObjetivos':
                    case 'Apreciacion':
                    case 'PlanPreanestesica':
                        $msm = 'Registro Exitoso';
                        break;
                    default:
                        $msm = 'Registro Exitoso';
                        break;
                        // default:
                        //     $msm = 'Registro Exitoso';
                        //     break;
                }
                return response()->json(['success' => true, 'message' => $msm]);
            } else {
                return response()->json(['error' => true, 'message' => 'Ocurrió un error al actualizar, inténtelo más tarde']);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'Ocurrió un error al actualizar, inténtelo más tarde', 'details' => $e->getMessage()]);
        }
    }
    public function updateplannnull($id, Request $request)
    {
        $campo = $request->input('campo');
        $detalle = $request->input('PlanPreanestesica'); // o cualquier otro campo que necesites actualizar
        // $detalle = $request->input('DatosObjetivos'); // o cualquier otro campo que necesites actualizar
        try {
            $affectedRows = NotaQuirurgico::where('IdNota', $id)->update([$campo => $detalle, 'FechaCierre' => null]);
            if ($affectedRows > 0) {
                $msm = '';
                switch ($campo) {
                    case 'PlanPreanestesica':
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
    public function getIdReporteAnestesiologo($idAtencion)
    {
        $atencion = Atencion::where('IdAtencion', $idAtencion)->with('anestesiologo.reporteAnestesiologo')->first();

        if ($atencion && $atencion->anestesiologo && $atencion->anestesiologo->reporteAnestesiologo) {
            return response()->json([
                'idReporteAnestesiologo' => $atencion->anestesiologo->reporteAnestesiologo->id
            ]);
        } else {
            return response()->json(['message' => 'No se encontró el reporte de anestesiología para esta atención'], 404);
        }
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
        $notaDiag = NotaQuirurgico::where('idAtencion', $valor)
            ->orderBy('FechaCierre', 'desc')
            ->first();
        if (!$notaDiag) {
            return response()->json(['message' => 'No hay notas de enfermería previas. Puede crear una nueva nota.'], 200);
        }
        return response()->json($notaDiag);
    }
}
