<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\RecetaFarm;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\SetEquipoRopa;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\CentroQuirurgico\Models\ReporteChequeoPreSop;
use Modules\Common\Http\Resources\Search\EmpleadoResource;
use Modules\CentroQuirurgico\Models\SetMaterialesQuirurgicos;
use Modules\CentroQuirurgico\Http\Resources\SetEquipoRopaResource;
use Modules\CentroQuirurgico\Http\Resources\RecetaQuirurgicoResource;
use Modules\CentroQuirurgico\Http\Requests\ReporteChequeoPreSopRequest;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionPreSopResource;
use Modules\CentroQuirurgico\Http\Resources\ReporteChequeoPreSopResource;
use Modules\CentroQuirurgico\Http\Resources\SetMaterialQuirurgicoResource;
use Modules\CentroQuirurgico\Models\ReporteDetalleLVCS;

class ReporteChequeoPreSopController extends Controller
{

    // public function index(Request $request)
    // {
    //     if (!$request->has('BuscarTexto')) {
    //         return response()->json(['error' => 'El ID de atención es requerido'], 400);
    //     }

    //     // Busca Programacion donde IdAtencion coincida y carga la relación 'atencion'
    //     $programacion = Programacion::where('IdAtencion', $request->BuscarTexto)
    //         ->with('atencion')
    //         ->first(); // Usamos first() porque es hasOne (solo debería haber uno)



    //     if (!$programacion) {
    //         return response()->json(['error' => 'No se encontraron registros para esa atención'], 404);
    //     }

    //     // Retorna usando un Resource (ej: ProgramacionResource)
    //     return new ProgramacionPreSopResource($programacion);
    // }
    public function index(Request $request)
    {
        $chequeopresop  = ReporteChequeoPreSop::with('detalleLVCS')->where('IdProgramacion', $request->IdProgramacion)->get();
        return response()->json([
            'data' => [
                'ChequeoPreSop' => ReporteChequeoPreSopResource::collection($chequeopresop)
            ]
        ]);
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





    public function guardarLVCS(Request $request)
    {
        //   dd('Datos recibidos:', $request->all()); // Ver qué datos llegan antes de la validación
        DB::beginTransaction();
        try {
            $reporteChequeoPreSop = new ReporteChequeoPreSop();
            $reporteChequeoPreSop->IdProgramacion = $request->IdProgramacion;
            $reporteChequeoPreSop->Tipo = $request->Tipo;
            $reporteChequeoPreSop->FechaCreacion =  now();
            $reporteChequeoPreSop->save();

            DB::commit();

            return response()->json([
                'message' => 'LVCS guardado correctamente',
                'data' => $reporteChequeoPreSop
            ], 201); // 201 = Created


        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    // public function guardarDetalleLVCS(Request $request)
    // {

    //     DB::beginTransaction();
    //     try {
    //         $reporteChequeoPreSop = (new ReporteChequeoPreSop())->saveData($request);
    //         (new ReporteDetalleLVCS())->saveData($request, $reporteChequeoPreSop->IdReporte);
    //         DB::commit();
    //         return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }
    public function guardarDetalleLVCS(Request $request)
    {
        DB::beginTransaction();
        try {

            $reporteChequeoPreSop = ReporteChequeoPreSop::find($request->IdReporte);
            //  Crear el detalle
            (new ReporteDetalleLVCS())->saveData($request, $reporteChequeoPreSop->IdReporte);

            DB::commit();
            return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getDetalleLVCS($idReporte, $tipoDetalle)
    {
        $detalle = ReporteDetalleLVCS::where('IdReporte', $idReporte)
            ->where('Tipo', $tipoDetalle)
            ->first();

        if (!$detalle) {
            return response()->json(['error' => 'No se encontró el detalle.'], 404);
        }

        return response()->json(['data' => $detalle]);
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

    public function show(ReporteChequeoPreSop $reporteChequeoPreSop, Request $request)
    {
        $reporteChequeoPreSop->load('detalleLVCS');
        // dd($request->all());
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


    // public function reporte(Request $request, ReporteChequeoPreSop $reporteChequeoPreSop)
    // {
    //     $reporte = $reporteChequeoPreSop;

    //     $view = view('centroquirurgico::reports.reporte-chequeo-pre-sop', compact('reporte'))->render();

    //     if ($request->format == 'html') return $view;

    //     $pdf = \App::make('snappy.pdf.wrapper');
    //     $pdf->setOption('margin-left', '5mm');
    //     $pdf->setOption('margin-right', '5mm');
    //     $pdf->setOption('margin-bottom', '20');
    //     $pdf->setOption('margin-top', '30mm');
    //     $pdf->setOption('header-html', view('common::reports.partials.header')->render());
    //     $pdf->loadHTML($view);
    //     return $pdf->inline("Reporte Anestesiologo {$reporte->IdReporteAc}.pdf");
    // }
    public function reporte(Request $request, ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        $reporteChequeoPreSop->load(
            'detalleLVCS'
        );
  //  dd($reporteChequeoPreSop->detalleLVCS);

        $view = view('centroquirurgico::reports.reporte-chequeo-pre-sop', compact('reporteChequeoPreSop'))->render();
    if ($request->format == 'html') return $view;
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
       // $pdf->setOption('footer-left', $reporteChequeoPreSop->programacion->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function insumos()
    {
        $enfermeria = ReporteChequeoPreSop::first(); // O usa otro criterio para obtener la enfermería correcta

        if (!$enfermeria) {
            return response()->json(['message' => 'No se encontró la enfermería asociada'], 404);
        }
        $programacion = $enfermeria->programacion;
        if (!$programacion) {
            return response()->json(['message' => 'No se encontró la programación asociada'], 404);
        }
        $idAtencion = $programacion->IdAtencion;
        $recetas = RecetaFarm::with(['Detalles.Item'])
            ->where('IdAtencion', $idAtencion)
            ->paginate(10);
        return RecetaQuirurgicoResource::collection($recetas);
    }
    public function equipos(Request $request)
    {
      
        $data = SetEquipoRopa::query()
            ->when($request->search, function ($query, $value) {
                $query->where('Nombre', 'like', "%{$value}%");
            })
            ->with('detalles.instrumentos')
            ->paginate($request->itemsPerPage ?? 10);
            //dd($data);
          //  dd($data); // ← Aquí ves todo el contenido antes de pasarlo al resource

        return SetEquipoRopaResource::collection($data);
    }
    public function instrumentos(Request $request)
    {
        $data = SetMaterialesQuirurgicos::query()
            ->when($request->search, function ($query, $value) {
                $query->where('Nombre', 'like', "%{$value}%");
            })
            ->with('detalles.instrumentos')
            ->paginate($request->itemsPerPage ?? 10);
        return SetMaterialQuirurgicoResource::collection($data);
    }
    // public function recetas(Request $request)
    // {
    //     $data = RecetaFarm::query()
    //         ->when($request->search, function ($q, $value) {
    //             $q->where('idReceta', 'like', "%{$value}%")
    //                 ->orWhere('idCuentaAtencion', 'like', "%{$value}%");
    //         })
    //         ->paginate($request->itemsPerPage ?? 10);

    //     return RecetaFarmResource::collection($data);
    // }
    public function recetas(Request $request)
    {
        $data = RecetaFarm::query()
            ->when($request->search, function ($q, $value) {
                $q->where('idReceta', 'like', "%{$value}%")
                    ->orWhere('idCuentaAtencion', 'like', "%{$value}%");
            })
            ->when($request->IdAtencion, function ($q, $IdAtencion) {
                $q->where('idCuentaAtencion', $IdAtencion); // Filtrando por IdAtencion
            })
            
            ->paginate($request->itemsPerPage ?? 10);
            

        return RecetaFarmResource::collection($data);
    }





    public function enfermeros(Request $request)
    {
        $data = Empleado::query()
            ->where('IdTipoEmpleado', 19) // Filtrar solo enfermeros
            ->when($request->search, function ($q, $value) {
                $q->where('Nombres', 'like', "%{$value}%")
                    ->orWhere('ApellidoPaterno', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return EmpleadoResource::collection($data);
    }
}
