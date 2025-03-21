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

use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionResource;
use Modules\CentroQuirurgico\Http\Requests\ReporteAnestesiologoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteAnestesiologoResource;
use Modules\Enfermeria\Models\Turno;


class ReporteAnestesiologoController extends Controller
{

    public function index(Request $request)
    {
        //  Verifica que el número de atención llega en la petición
        if (!$request->has('BuscarTexto')) {
            return response()->json(['error' => 'El número de atención es requerido'], 400);
        }
        //  Busca la programación que tiene ese número de atención
        $data = Programacion::where('IdAtencion', $request->BuscarTexto)
            ->with('Especialidad', 'Diagnosticos', 'Procedimientos', 'Atencion.Estancias.Servicio') // Carga la relación Especialidad
            ->get();

        //  Verifica qué datos está devolviendo antes de enviar la respuesta
        if ($data->isEmpty()) {
            return response()->json(['error' => 'No se encontraron registros para esa atención'], 404);
        }
        return response()->json($data);
    }


    // public function store(ReporteAnestesiologoRequest $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $reporteAnestesiologo = (new ReporteAnestesiologo())->saveData($request);
    //         // return new ReporteAnestesiologoResource($reporteAnestesiologo);
    //         DB::commit();
    //         return new ReporteAnestesiologoResource($reporteAnestesiologo);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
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
            return response()->json($e->getMessage(), 500);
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
        DB::beginTransaction();
        try {
            $deleted = $reporteAnestesiologo->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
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
        $view = view('centroquirurgico::reports.reporte-anestesiologo', compact('reporteAnestesiologo'))->render();
        if ($request->format == 'html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $reporteAnestesiologo->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());

        $pdf->loadHTML($view);
        return $pdf->inline();
    }






    public function obtenerSignosVitales(Request $request)
    {

        $atencion = Atencion::find($request->IdAtencion);
        $estancia = Estancia::find($request->IdEstancia); // agregado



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

    public function graficaSv_old(Request $request)
    {
        $tipoServicio = TipoServicio::find(TipoServicio::EMERGENCIA);

        //$ups = 'EMERGENCIA';

        $hojaGrafica = HojaGrafica::find($request->IdAtencion);

        $atencion = Atencion::find($request->IdAtencion);
        $estancia = Estancia::find($request->IdEstancia); // agregado

        // $hojas = $hojaGrafica->calDatos();
        $hojas = $hojaGrafica->calDatosPorHoja($request->IdEstancia);

        $views = [];
        // Renderizar cada hoja en una vista separada
        foreach ($hojas as $nroHoja => $datosPorHoja) {
            $datasets = HojaGrafica::buildDatasets($datosPorHoja['SignosVitales'], $nroHoja, $datosPorHoja['FechaInicio']);

            $views[] = view('centroquirurgico::reports.index', [
                'datos' => $datosPorHoja,
                'datasets' => $datasets,
                'atencion' => $atencion,
                'estancia' => $estancia,
                //'ups' => $ups,
            ])->render();
        }

        if ($request->format == 'html') {
            return implode('<div style="page-break-after: always;"></div>', $views);
        }

        if ($request->format == 'html') return $view;

        $pdf = SnappyPdf::loadHTML(implode('<div style="page-break-after: always;"></div>', $views));
        $pdf->setOption('page-size', 'A4');
        $pdf->setOption('margin-top', '8mm');
        $pdf->setOption('margin-left', '8mm');
        $pdf->setOption('margin-right', '8mm');
        $pdf->setOption('margin-bottom', '0mm');
        $pdf->setOption('footer-html', '<div></div>');
        $pdf->setOption('footer-line', false);
        return $pdf->inline();
    }


    public function graficaSv(Request $request)
    {
        $tipoServicio = TipoServicio::find(TipoServicio::EMERGENCIA);
        $hojaGrafica = HojaGrafica::find($request->IdAtencion);
        $atencion = Atencion::find($request->IdAtencion);
        $estancia = Estancia::find($request->IdEstancia);
    
        $hojas = $hojaGrafica->calDatosPorHoja($request->IdEstancia);
    
        $views = [];
        foreach ($hojas as $nroHoja => $datosPorHoja) {
            $datasets = HojaGrafica::buildDatasets($datosPorHoja['SignosVitales'], $nroHoja, $datosPorHoja['FechaInicio']);
    
            $views[] = view('centroquirurgico::reports.index', [
                'datos' => $datosPorHoja,
                'datasets' => $datasets,
                'atencion' => $atencion,
                'estancia' => $estancia,
            ])->render();
        }
    
        // Siempre devolver el HTML sin procesarlo en PDF
        return response()->make(implode('<div style="page-break-after: always;"></div>', $views));
    }
    










    
}
