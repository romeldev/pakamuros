<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Estancia;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\CentroQuirurgico\Models\HojaGrafica;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\RecetaGeneral;
use Modules\CentroQuirurgico\Models\ReporteCirujano;
use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;
use Modules\Common\Http\Resources\Search\ServicioResource;
use Modules\CentroQuirurgico\Models\AnestesiologoProfesional;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionResource;
use Modules\CentroQuirurgico\Http\Requests\ReporteAnestesiologoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteAnestesiologoResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionAnestesiolgoResource;


class ReporteAnestesiologoController extends Controller
{

    public function index(Request $request)
    {
        $anestesiologos  = ReporteAnestesiologo::where('IdProgramacion', $request->IdProgramacion)->get();
        return response()->json([
            'data' => [
                'Anestesiologo' => ReporteAnestesiologoResource::collection($anestesiologos)
            ]
        ]);
    }

    public function store(ReporteAnestesiologoRequest $request)
    {
        DB::beginTransaction();
        try {
            $anestesiologo = (new ReporteAnestesiologo())->saveData($request);

            $anestesiologo->load([
                'AnestesiologoDiagnosticos.Diagnostico',
                'AnestesiologoProcedimientos.Procedimiento',
                'AnestesiologoProfesionales.Profesional',
            ]);
            // dd($programacion->toArray());
            // return new ProgramacionResource($programacion);
            DB::commit();
            return new ReporteAnestesiologoResource($anestesiologo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 400); // Puedes usar 400 (Bad Request) o 422
            //  return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteAnestesiologoRequest $request, ReporteAnestesiologo $reporteAnestesiologo)
    {
        DB::beginTransaction();
        try {
            $reporteAnestesiologo->saveData($request);
            // return new ReporteAnestesiologoResource($reporteAnestesiologo);
            DB::commit();
            return new ReporteAnestesiologoResource($reporteAnestesiologo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(ReporteAnestesiologo $reporteAnestesiologo)
    {
        DB::connection()->beginTransaction();
        try {
            $reporteAnestesiologo->AnestesiologoProfesionales()->delete();
            $reporteAnestesiologo->AnestesiologoDiagnosticos()->delete();
            $reporteAnestesiologo->AnestesiologoProcedimientos()->delete();
            $deleted = $reporteAnestesiologo->delete();
            DB::connection()->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    // public function report(Request $request, ReporteAnestesiologo $reporteAnestesiologo)
    // {
    //     $config = [
    //         'output' => request()->format ?? 'inline',
    //         'title' => 'ReporteAnestesiologo-' . time(),
    //         'options' => [
    //             'margin-top' => '30mm',
    //         ]
    //     ];

    //     return $reporteAnestesiologo->makeDocumento($config);
    // }
    public function report(Request $request, ReporteAnestesiologo $reporteAnestesiologo)
    {
        $reporteAnestesiologo->load(
            'programacion.reporteCirujano.reporteCirujanoDiagnosticos.diagnostico',
            'programacion.reporteCirujano.reporteCirujanoProcedimientos.procedimiento',
            'programacion.reporteCirujano.cirujanos',
            'programacion.reporteCirujano.anestesiologos',
            'programacion.reporteCirujano.enfermeras',
            'programacion.reporteCirujano.tecnicos',
            'anestesiologoProcedimientos',
            'tipoAnestesia',
            'cirujanos',
            'anestesiologos',
            'enfermeras',
            'tecnicos',
            'notasQuirurgicas',
            'programacion.reporteCirujano',
        );
        // $reporteAnestesiologo->load('programacion.reporteCirujano.reporteCirujanoDiagnosticos', 'anestesiologoProcedimientos', 'tipoAnestesia', 'cirujanos', 'anestesiologos', 'enfermeras', 'tecnicos', 'notasQuirurgicas');
        $view = view('centroquirurgico::reports.reporte-anestesiologo', compact('reporteAnestesiologo'))->render();
        if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        //$pdf->setOption('footer-left', $reporteAnestesiologo->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function obtenerSignosVitales(Request $request)
    {
        $atencion = Atencion::find($request->IdAtencion);
        $estancia = Estancia::find($request->IdEstancia);
        $signos_vitales = DB::table('cqx_signos_vitales')
            ->where('IdAtencion', $request->IdAtencion)
            ->orderBy('FechaCreacion', 'Desc')
            ->first();

        return response()->json([
            'atencion' => $atencion,
            'estancia' => $estancia,
            'signos_vitales' => $signos_vitales
        ]);
    }

    public function graficaSv(Request $request)
    {
        $tipoServicio = TipoServicio::find(TipoServicio::EMERGENCIA);
        $hojaGrafica = HojaGrafica::find($request->IdAtencion);
        $atencion = Atencion::find($request->IdAtencion);
        $estancia = Estancia::find($request->IdEstancia);


        if (!$hojaGrafica || !$atencion || !$estancia) {
            return response()->json(['error' => 'Datos incompletos: hoja, atención o estancia no encontrados.'], 404);
        }

        $recetaGeneralId = DB::table('cqx_RecetasGeneral')
            ->where('IdAtencion', $request->IdAtencion)
            ->value('IdRecetaGeneral');

        // if (!$recetaGeneralId) {
        //     return response()->json(['mensaje' => 'No hay registro de monitoreo (Signos vitales y Medicamentos).'], 404);
        // }

        // Cargar el modelo RecetaGeneral usando Route Model Binding
        $recetaData = RecetaGeneral::with('cabecerasReceta.detalles.detallesDosis', 'cabecerasReceta.detalles.detallesDosis.item')
            ->where('IdAtencion', $request->IdAtencion)->get();

        $hojas = $hojaGrafica->calDatosPorHoja($request->IdEstancia);

        if (empty($hojas)) {
            return response()->json(['error' => 'No hay datos de signos vitales para esta estancia.'], 404);
        }

        // dd($hojas);

        $views = [];
        foreach ($hojas as $nroHoja => $datosPorHoja) {
            $datasets = HojaGrafica::buildDatasets($datosPorHoja['SignosVitales'], $nroHoja, $datosPorHoja['FechaInicio']);
            //   dd($datosPorHoja);

            $views[] = view('centroquirurgico::reports.index', [
                'datos' => $datosPorHoja,
                'datasets' => $datasets,
                'atencion' => $atencion,
                'estancia' => $estancia,
                'recetaData' => $recetaData,
            ])->render();
        }

        if ($request->format == 'html') {
            return implode('<div style="page-break-after: always;"></div>', $views);
        }

        $pdf = SnappyPdf::loadHTML(implode('<div style="page-break-after: always;"></div>', $views));
        $pdf->setOption('page-size', 'A4');
        $pdf->setOption('margin-top', '8mm');
        $pdf->setOption('margin-left', '7mm');
        $pdf->setOption('margin-right', '8mm');
        $pdf->setOption('margin-bottom', '0mm');
        $pdf->setOption('footer-html', '<div></div>');
        $pdf->setOption('footer-line', false);

        return $pdf->inline();
    }

    public function guardarfechas(Request $request)
    {

        $ReporteAnestesiologo = ReporteAnestesiologo::where('IdReporteAnestesiologo', $request->IdReporteAnestesiologo)
            ->first();

        $ReporteAnestesiologo->FinAnestesia = $request->FinAnestesia;
        $ReporteAnestesiologo->FinCirugia = $request->FinCirugia;
        $ReporteAnestesiologo->InicioAnestesia = $request->InicioAnestesia;
        $ReporteAnestesiologo->InicioCirugia = $request->InicioCirugia;
        $ReporteAnestesiologo->save();

        return response()->json([
            'msje' => "registro actualizado",
        ]);
    }
    public function datos(Request $request)
    {
        DB::beginTransaction();
        try {
            $reporteAnestesiologo = ReporteAnestesiologo::where('IdReporteAnestesiologo', $request->IdReporteAnestesiologo)->first();
            $reporteAnestesiologo->saveDiagnosticos($request->Diagnosticos);
            $reporteAnestesiologo->saveProcedimientos($request->Procedimientos);
            $reporteAnestesiologo->IdTipoAnestesiaAplicada = $request->IdTipoAnestesiaAplicada;
            $reporteAnestesiologo->Induccion = $request->Induccion;
            $reporteAnestesiologo->Mantenimiento = $request->Mantenimiento;
            $reporteAnestesiologo->Indicaciones = $request->Indicaciones;
            $reporteAnestesiologo->RecuperacionPostAnestesica = $request->RecuperacionPostAnestesica;
            $reporteAnestesiologo->CondicionAbandonarSop = $request->CondicionAbandonarSop;
            $reporteAnestesiologo->IdDestinoPaciente = $request->IdDestinoPaciente;
            $reporteAnestesiologo->save();
            DB::commit();
            return response()->json($reporteAnestesiologo, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function Profesionales(Request $request)
    {
        DB::beginTransaction();

        try {
            $reporteAnestesiologo = ReporteAnestesiologo::where('IdReporteAnestesiologo', $request->IdReporteAnestesiologo)->first();
            if (!$reporteAnestesiologo) {
                return response()->json(['error' => 'Reporte de anestesiología no encontrado'], 404);
            }
            if ($request->has('Anestesiologos') && !empty($request->Anestesiologos)) {
                $anestesiologos = $request->Anestesiologos; // Un array de anestesiologos
                // dd( $anestesiologos);

                $detalles = collect($anestesiologos)->mapWithKeys(function ($row) {
                    if (isset($row['IdEmpleado']) && isset($row['Rol'])) {
                        return [
                            $row['IdEmpleado'] => [
                                'Tipo' => AnestesiologoProfesional::TIPO_ANESTESIOLOGO, // Tipo fijo para anestesiologo
                                'Rol' => $row['Rol'],  // Asignamos el rol
                            ]
                        ];
                    }
                    return [];
                })->toArray();
                $reporteAnestesiologo->Profesionales()->syncWithoutDetaching($detalles);
            }
            DB::commit();
            $reporteAnestesiologo->load(['AnestesiologoProfesionales.Profesional']);
            return response()->json($reporteAnestesiologo, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function eliminarProfesional(Request $request)
    {
        // dd($request->all()); // Esto debería mostrar tanto "IdReporteAnestesiologo" como "IdEmpleado"
        DB::beginTransaction();
        try {
            $reporteAnestesiologo = ReporteAnestesiologo::where('IdReporteAnestesiologo', $request->IdReporteAnestesiologo)->first();
            if (!$reporteAnestesiologo) {
                return response()->json(['error' => 'Reporte de anestesiología no encontrado'], 404);
            }
            if ($request->has('IdEmpleado')) {
                $reporteAnestesiologo->Profesionales()->detach($request->IdEmpleado);
            } else {
                return response()->json(['error' => 'IdEmpleado no proporcionado'], 400);
            }
            DB::commit();
            return response()->json(['success' => 'Anestesiologo eliminado correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function ultimafecha()
    {
        $ReporteCirujano = ReporteCirujano::orderBy('IdReporteCirujano', 'desc')->first();
        if ($ReporteCirujano) {
            return response()->json([
                'msje' => "Registro actualizado",
                'data' =>  $ReporteCirujano,
            ]);
        }
        return response()->json([
            'msje' => 'No se encontró el registro',
        ]);
    }
    public function serviciosReporteAnestesiologo(Request $request)
    {
        $perPage = $request->input('itemsPerPage', 10);
        $idFuente = $request->input('idFuenteFinanciamiento'); // o el nombre que uses
        $data = DB::table('vw_ServiciosFinanciamiento')
            ->where('idFuenteFinanciamiento', $idFuente)
            ->when($request->search, function ($q, $search) {
                $q->where(function ($subquery) use ($search) {
                    $subquery->where('Nombre', 'like', "%{$search}%")
                        ->orWhere('Codigo', 'like', "%{$search}%");
                });
            })
            ->paginate($perPage);
        return ServicioResource::collection($data);
    }
}
