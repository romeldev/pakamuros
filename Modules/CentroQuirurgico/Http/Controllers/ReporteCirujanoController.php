<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Firma\Models\Documento;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\ReporteCirujano;
use Modules\CentroQuirurgico\Models\TecnicoProfesional;
use Modules\CentroQuirurgico\Models\CirujanoProfesional;
use Modules\CentroQuirurgico\Models\EnfermeraProfesional;
use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;
use Modules\CentroQuirurgico\Models\AnestesiologoProfesional;
use Modules\CentroQuirurgico\Http\Resources\AtencionPCQXResource;
use Modules\CentroQuirurgico\Http\Requests\ReporteCirujanoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteCirujanoResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionCirujanoResource;

class ReporteCirujanoController extends Controller
{


    public function index(Request $request)
    {
        $cirujanos  = ReporteCirujano::where('IdProgramacion', $request->IdProgramacion)->get();
        return response()->json([
            'data' => [
                'Cirujano' => ReporteCirujanoResource::collection($cirujanos)
            ]
        ]);
    }


    public function store(ReporteCirujanoRequest $request)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano = (new ReporteCirujano())->saveData($request);
            $reporteCirujano->load([
                'ReporteCirujanoDiagnosticos.Diagnostico',
                'ReporteCirujanoProcedimientos.Procedimiento',
                'ReporteCirujanoDrenajes.Drenaje',
                'CirujanoProfesionales.Profesional',

            ]);
            // return new ReporteCirujanoResource($reporteCirujano);
            DB::commit();
            return new ReporteCirujanoResource($reporteCirujano);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteCirujanoRequest $request, ReporteCirujano $reporteCirujano)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano->saveData($request);
            // return new ReporteCirujanoResource($reporteCirujano);
            DB::commit();
            return new ReporteCirujanoResource($reporteCirujano);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteCirujano $reporteCirujano)
    {
        return new ReporteCirujanoResource($reporteCirujano);
    }

    public function destroy(ReporteCirujano $reporteCirujano)
    {
        DB::connection()->beginTransaction();
        try {
            // Eliminar relaciones hijas primero
            $reporteCirujano->ReporteCirujanoDiagnosticos()->delete();
            $reporteCirujano->ReporteCirujanoProcedimientos()->delete();
            $reporteCirujano->ReporteCirujanoDrenajes()->delete();
            $reporteCirujano->CirujanoProfesionales()->delete();

            // Luego eliminar el reporte principal
            $deleted = $reporteCirujano->delete();

            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }



    // public function report(Request $request, ReporteCirujano $reporteCirujano)
    // {
    //     $config = [
    //         'output' => request()->format?? 'inline',
    //         'title' => 'ReporteCirujano-'. time(),
    //         'options' => [
    //             'margin-top' => '30mm',
    //         ]
    //     ];

    //     return $reporteCirujano->makeDocumento($config);
    // }
    public function report(Request $request, ReporteCirujano $reporteCirujano)
    {
        $reporteCirujano->load(
            'reporteCirujanoDrenajes',
            'cirujanos',
            'anestesiologos',
            'enfermeras',
            'tecnicos',
            'programacion.reporteAnestesiologo.anestesiologos',
            'programacion.reporteAnestesiologo',
        );
        // dd($reporteCirujano->reporteCirujanoDrenajes);
        $view = view('centroquirurgico::reports.reporte-cirujano', compact('reporteCirujano'))->render();
        if ($request->format == 'html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        // $pdf->setOption('footer-left', $reporteCirujano->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());

        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function generate(ReporteCirujano $reporteCirujano)
    {
        DB::connection('doc')->beginTransaction();
        try {
            $doc = $reporteCirujano->saveDocumento(['Titulo' => 'Reporte Cirujano']);
            $data = [
                'IdDocumento' => $doc->IdDocumento,
                'TieneFirmas' => $doc->TieneFirmas,
            ];
            // return response()->json(['data' => $data]);
            DB::connection('doc')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('doc')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function documento(ReporteCirujano $reporteCirujano)
    {
        $doc = $reporteCirujano->documento;
        $contentB64 = $doc->Firmado ?? $doc->Original;
        $contents = base64_decode($contentB64);
        return response($contents)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="reporte-cirujano.pdf"');
    }
    // public function ultimafecha()

    // {
    //     $ReporteAnestesiologo = ReporteAnestesiologo::orderBy('IdReporteAnestesiologo', 'desc')->first();
    //     if ($ReporteAnestesiologo) {
    //         return response()->json([
    //             'msje' => "Registro actualizado",
    //             'data' =>  $ReporteAnestesiologo,
    //         ]);
    //     }
    //     return response()->json([
    //         'msje' => 'No se encontró el registro',
    //     ]);
    // }
    public function ultimafecha(Request $request)
    {
        // Corregido el acceso al request
        $idProgramacion = $request->query('IdProgramacion'); // para GET con parámetros en la URL

        $reporte = ReporteAnestesiologo::where('IdProgramacion', $idProgramacion)->first();

        if ($reporte) {
            return response()->json([
                'msje' => "Registro encontrado",
                'data' => [
                    'InicioAnestesia' => $reporte->InicioAnestesia,
                    'FinAnestesia' => $reporte->FinAnestesia,
                    'InicioCirugia' => $reporte->InicioCirugia,
                    'FinCirugia' => $reporte->FinCirugia,
                ],
            ]);
        }

        return response()->json([
            'msje' => 'No se encontró un reporte para el IdProgramacion indicado.',
        ]);
    }



    public function Profesionales(Request $request)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano = ReporteCirujano::where('IdReporteCirujano', $request->IdReporteCirujano)->first();
            if (!$reporteCirujano) {
                return response()->json(['error' => 'Reporte de cirujano no encontrado'], 404);
            }
            if ($request->has('Cirujanos') && !empty($request->Cirujanos)) {
                $cirujanos = $request->Cirujanos; // Un array de cirujanos
                $detallesCirujanos = collect($cirujanos)->mapWithKeys(function ($row) {
                    if (isset($row['IdEmpleado']) && isset($row['Rol'])) {
                        return [
                            $row['IdEmpleado'] => [
                                'Tipo' => CirujanoProfesional::TIPO_CIRUJANO,
                                'Rol' => $row['Rol'],
                            ]
                        ];
                    }
                    return [];
                })->toArray();
                $reporteCirujano->Profesionales()->syncWithoutDetaching($detallesCirujanos);
            }
            if ($request->has('Enfermeras') && !empty($request->Enfermeras)) {
                $enfermeras = $request->Enfermeras; // Un array de enfermeras
                $detallesEnfermeras = collect($enfermeras)->mapWithKeys(function ($row) {
                    if (isset($row['IdEmpleado']) && isset($row['Rol'])) {
                        return [
                            $row['IdEmpleado'] => [
                                'Tipo' => EnfermeraProfesional::TIPO_ENFERMERA,
                                'Rol' => $row['Rol'],
                            ]
                        ];
                    }
                    return [];
                })->toArray();
                // Sincronizar Enfermeras
                $reporteCirujano->Profesionales()->syncWithoutDetaching($detallesEnfermeras);
            }
            if ($request->has('Tecnicos') && !empty($request->Tecnicos)) {
                $tecnicos = $request->Tecnicos; // Un array de técnicos
                $detallesTecnicos = collect($tecnicos)->mapWithKeys(function ($row) {
                    if (isset($row['IdEmpleado']) && isset($row['Rol'])) {
                        return [
                            $row['IdEmpleado'] => [
                                'Tipo' => TecnicoProfesional::TIPO_TECNICO,
                                'Rol' => $row['Rol'],
                            ]
                        ];
                    }
                    return [];
                })->toArray();
                // Sincronizar Técnicos
                $reporteCirujano->Profesionales()->syncWithoutDetaching($detallesTecnicos);
            }
            DB::commit();
            $reporteCirujano->load(['CirujanoProfesionales.Profesional']);
            return response()->json($reporteCirujano, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function datosCirujano(Request $request)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano = ReporteCirujano::where('IdReporteCirujano', $request->IdReporteCirujano)->first();
            $reporteCirujano->saveDiagnosticos($request->Diagnosticos);
            $reporteCirujano->saveProcedimientos($request->Procedimientos);
            $reporteCirujano->saveDrenajes($request->Drenajes);
            $reporteCirujano->HallazgosQuirurgicos = $request->HallazgosQuirurgicos;
            $reporteCirujano->ProcedimientoQuirurgico = $request->ProcedimientoQuirurgico;
            $reporteCirujano->IdTipoRecuentoGasa = $request->IdTipoRecuentoGasa;
            $reporteCirujano->RecuentoGasasObservacion = $request->RecuentoGasasObservacion;
            $reporteCirujano->Observaciones = $request->Observaciones;
            $reporteCirujano->TieneMuestraQuirurgica = $request->TieneMuestraQuirurgica;
            $reporteCirujano->save();

            DB::commit();
            return response()->json($reporteCirujano, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function guardarfechas(Request $request)
    {

        $ReporteCirujano = ReporteCirujano::where('IdReporteCirujano', $request->IdReporteCirujano)
            ->first();
        $ReporteCirujano->InicioCirugia = $request->InicioCirugia;
        $ReporteCirujano->FinCirugia = $request->FinCirugia;
        $ReporteCirujano->save();

        return response()->json([
            'msje' => "registro actualizado",
        ]);
    }
    public function historial(Atencion $atencion)
    {
        $atenciones = Atencion::where('IdPaciente', $atencion->IdPaciente)
            ->whereIn('IdTipoServicio', [TipoServicio::CONSULTA_EXTERNA, TipoServicio::EMERGENCIA, TipoServicio::HOSPITALIZACION])
            ->where('IdCuentaAtencion', '<>', $atencion->IdCuentaAtencion)
            //  ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            //->whereDate('FechaIngreso', '<', $atencion->FechaIngreso->format('Y-m-d'))
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->with([
                'ServicioIngreso',
                'MedicoIngreso.Empleado',
                //'AtencionCe',
            ])
            ->get();
        return ReporteCirujanoResource::collection($atenciones);
    }
    public function eliminarcirujano(Request $request)
    {
        $cirujano = CirujanoProfesional::findOrFail($request->id);
        $cirujano->delete();

        return response()->json(['message' => 'Eliminado correctamente']);
    }

}
