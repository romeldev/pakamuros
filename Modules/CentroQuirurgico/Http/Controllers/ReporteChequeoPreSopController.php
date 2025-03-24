<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\RecetaFarm;
use Modules\CentroQuirurgico\Models\ReporteChequeoPreSop;
use Modules\CentroQuirurgico\Http\Resources\RecetaQuirurgicoResource;
use Modules\CentroQuirurgico\Http\Requests\ReporteChequeoPreSopRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteChequeoPreSopResource;

class ReporteChequeoPreSopController extends Controller
{
    public function index(Request $request)
    {
        $data = ReporteChequeoPreSop::query()
            ->with([
                'Programacion',
                // 'Atencion.Paciente',
                // 'Sala',
                // 'Especialidad',
                // 'TipoAnestesia',
                // 'Diagnosticos',
                // 'Procedimientos',
                // 'Cirujanos',
                // 'Anestesiologos',
            ])
            // ->orderBy('IdSala')
            // ->orderBy('IdReporteChequeoPreSop')
            ->paginate($request->itemsPerPage ?? 10);

        return ReporteChequeoPreSopResource::collection($data);
    }

    public function store(ReporteChequeoPreSopRequest $request)
    {
        //   dd('Datos recibidos:', $request->all()); // Ver qué datos llegan antes de la validación
        DB::beginTransaction();
        try {
            $reporteChequeoPreSop = (new ReporteChequeoPreSop())->saveData($request);
            // return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
            DB::commit();
            return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteChequeoPreSopRequest $request, ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        DB::beginTransaction();
        try {
            $reporteChequeoPreSop->saveData($request);
            // return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
            DB::commit();
            return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
    }

    public function destroy(ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        DB::beginTransaction();
        try {
            $deleted = $reporteChequeoPreSop->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    // public function reporte(ReporteChequeoPreSop $ReporteChequeoPreSop)
    // {
    //     $path = 'C:\Users\romel\OneDrive\Documentos\ConstanciasPago230007601500.pdf';

    //     // ver pdf en el navegador
    //     return response()->file($path);
    // }


    public function reporte(Request $request, ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        $reporte = $reporteChequeoPreSop;

        $view = view('centroquirurgico::reports.reporte-chequeo-pre-sop', compact('reporte'))->render();

        if ($request->format == 'html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '20');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('common::reports.partials.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline("Reporte Anestesiologo {$reporte->IdReporteAc}.pdf");
    }

    public function insumos()
    {
        // Obtener ReporteChequeoPreSop actual directamente (sin depender del usuario autenticado)
        $enfermeria = ReporteChequeoPreSop::first(); // O usa otro criterio para obtener la enfermería correcta

        // Verificar si hay una enfermería encontrada
        if (!$enfermeria) {
            return response()->json(['message' => 'No se encontró la enfermería asociada'], 404);
        }
        // Obtener la programación desde la relación en ReporteChequeoPreSop
        $programacion = $enfermeria->programacion;
        // Verificar si se encontró la programación
        if (!$programacion) {
            return response()->json(['message' => 'No se encontró la programación asociada'], 404);
        }
        // Obtener el IdAtencion desde Programacion
        $idAtencion = $programacion->IdAtencion;
        // Obtener recetas filtradas por IdAtencion
        $recetas = RecetaFarm::with(['Detalles.Item'])
            ->where('IdAtencion', $idAtencion)
            ->paginate(10); // Número de elementos por página
        return RecetaQuirurgicoResource::collection($recetas);
    }


    //     public function insumos(Request $request)
    // {
    //     $recetas = RecetaFarm::with(['Detalles.Item'])
    //         ->where('IdAtencion', $request->IdAtencion)
    //         ->when($request->search, function ($q, $value) {
    //             $q->whereHas('Detalles.Item', function ($query) use ($value) {
    //                 // Usa los nombres de columna correctos de FactCatalogoBienesInsumos
    //                 $query->where('Codigo', 'like', "%{$value}%")  
    //                       ->orWhere('Nombre', 'like', "%{$value}%");
    //             });
    //         })
    //         ->paginate($request->itemsPerPage ?? 10);

    //     return RecetaQuirurgicoResource::collection($recetas);
    // }




}
