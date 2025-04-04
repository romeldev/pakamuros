<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\Evolucion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EvolucionRequest;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\EvolucionStoreRequest;
use Modules\Emergencia\Http\Resources\EvolucionInfoResource;
use Modules\Emergencia\Http\Resources\RecetaPreviaDetalleResource;
use Modules\Emergencia\Http\Resources\RecetaPreviaResource;
use Modules\Emergencia\Http\Resources\EvolucionResource;
use Modules\Emergencia\Models\FuncionBiologica;

class EvolucionController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'SecuenciaEstancia' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Evolucion::where([
            'IdAtencion' => $request->IdAtencion,
            'SecuenciaEstancia' => $request->SecuenciaEstancia,
        ])->with([
            'Medico',
            'Servicio',
        ])
        ->orderBy('Fecha', 'desc')
        ->get();
        return EvolucionResource::collection($data);
    }

    public function store(EvolucionStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $evolucion = (new Evolucion())->saveData($request);

            $evolucion->load([
                'Servicio',
                'Medico.Empleado',

                'EvolucionDiagnosticos.Diagnostico',
                'EvolucionDiagnosticos.OrdenDx',
                'EvolucionDiagnosticos.SubClasificacionDx',

                'EvolucionDietas.TipoRacion',
                'EvolucionDietas.Consistencia',
                'EvolucionDietas.DietaTipo1',
                'EvolucionDietas.DietaTipo2',

                'RecetasFarm',
                'RecetasFarm.Estado',
                'RecetasFarm.PuntoCarga',
                'RecetasFarm.Detalles.Item',

                'RecetasServ',
                'RecetasServ.Estado',
                'RecetasServ.PuntoCarga',
                'RecetasServ.Detalles.Item',

                'EvolucionInterconsultas.EspecialidadSolicitante',
                'EvolucionInterconsultas.EspecialidadSolicitada',
                'EvolucionInterconsultas.MedicoSolicitante.Empleado',
                'EvolucionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

                'SignoVital',
            ]);
            // return new EvolucionInfoResource($evolucion);
            DB::commit();
            return new EvolucionInfoResource($evolucion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function update(EvolucionRequest $request, Evolucion $evolucion)
    {
        DB::beginTransaction();
        try {
            $evolucion->updateData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new EvolucionResource($evolucion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Evolucion $evolucion)
    {
        $evolucion->load([
            'Servicio',
            'Medico.Empleado',

            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.OrdenDx',
            'EvolucionDiagnosticos.SubClasificacionDx',

            'EvolucionDietas.TipoRacion',
            'EvolucionDietas.Consistencia',
            'EvolucionDietas.DietaTipo1',
            'EvolucionDietas.DietaTipo2',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'Interconsultas.EspecialidadSolicitante',
            'Interconsultas.EspecialidadSolicitada',
            'Interconsultas.MedicoSolicitante.Empleado',
            'Interconsultas.InterconsultaDiagnosticos.Diagnostico',

            'SignoVital',
        ]);
        return new EvolucionInfoResource($evolucion);
    }

    public function destroy(Evolucion $evolucion)
    {
        DB::beginTransaction();
        try {
            $data = $evolucion->deleteData();
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $evolucion->IdEvolucion, $evolucion->getTable(), deviceName(), $evolucion->toArray() );
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function recetasPrevias(Request $request, Evolucion $evolucion)
    {
        $visitaMedicaAnterior = Evolucion::where('IdEvolucion', '<>', $evolucion->IdEvolucion)
        ->orderBy('IdEvolucion', 'desc')
        ->first();

        if($visitaMedicaAnterior){


            $visitaRecetas = $visitaMedicaAnterior->visitaRecetas()
                ->with([
                    'medico',
                    'servicio',
                    'estado',
                    'puntoCarga',
                ])
                ->orderBy('idReceta', 'desc')
                ->get();
            return RecetaPreviaResource::collection($visitaRecetas);
        }else {
            // si es la primera visita consultar las recetas de la consulta
            $atencionRecetas = $evolucion->atencion->recetas()->whereNull('IdEvolucion')
                ->with([
                    'medico',
                    'servicio',
                    'estado',
                    'puntoCarga',
                ])
                ->orderBy('idReceta', 'desc')
                ->get();
            return RecetaPreviaResource::collection($atencionRecetas);
        }
    }

    public function recetaPreviaDetalle(Evolucion $evolucion, $IdReceta)
    {
        //TODO: cargar con resultados
        $data = RecetaDetalle::where('idReceta', $IdReceta)->with([
            'diagnostico', 'via', 'dosis',
        ])->get();
        return RecetaPreviaDetalleResource::collection(($data));
    }

    public function reporte(Request $request, Evolucion $evolucion)
    {
        $atencion = $evolucion->atencion;
        $ultimaEvolucion = $evolucion->atencion->UltimaEvolucion;
        $esUltimaEvolucion = $evolucion->IdEvolucion == $ultimaEvolucion->IdEvolucion;
        $funcionesBiologicas = FuncionBiologica::where('Activo',True)->get();

        $evolucion->load([
            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.SubClasificacionDx',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
            'RecetasDetallesServ.RecetaServ.PuntoCarga',
            'Interconsultas.EspecialidadSolicitada',
            'Interconsultas.MotivoInterconsulta',
            'RecetasDetallesFarm.Item',
            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            'EvolucionFuncionBiologica.FuncionBiologica',
            'EvolucionFuncionBiologica.FbValor',
        ]);


        $title = $request->tipo=='ingreso'? 'REPORTE - NUEVO INGRESO': 'EVOLUCIÓN CLÍNICA';

        // dd($evolucion->toArray());

        $view = view('emergencia::reports.evolucion', compact('title', 'atencion', 'evolucion','esUltimaEvolucion','funcionesBiologicas'))->render();

        if($request->format=='html') return $view;
        
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $evolucion->Medico->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        // $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function savePrescripcion(Request $request, Evolucion $evolucion)
    {
        DB::beginTransaction();
        try {
            $evolucion->Prescripcion = $request->Prescripcion;
            $evolucion->save();
            DB::commit();
            return response()->json(['data' => $evolucion->Prescripcion]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reporteEnfermedad(Request $request, Evolucion $evolucion)
    {
        $atencion = $evolucion->atencion;

        $evolucion->load([
            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.SubClasificacionDx',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
        ]);
        $title = 'ENFERMEDAD ACTUAL';
        $view = view('emergencia::reports.enfermedadActual', compact('title', 'atencion', 'evolucion'))->render();
        
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $evolucion->Medico->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }


    public function saveIndicaciones(Request $request, Evolucion $evolucion)
    {
        DB::beginTransaction();
        try {
            $evolucion->Prescripcion = $request->Prescripcion;
            $evolucion->save();
            DB::commit();
            return response()->json(['data' => $evolucion->Prescripcion]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reportePrescripcion(Request $request, Evolucion $evolucion){
        $atencion = $evolucion->atencion;

        $evolucion->load([
            'EvolucionDiagnosticos.Diagnostico',
            'EvolucionDiagnosticos.SubClasificacionDx',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
        ]);
        $title = 'ORDENES MÉDICAS';
        $view = view('emergencia::reports.prescripcion', compact('title', 'atencion', 'evolucion'))->render();
        
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $evolucion->Medico->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
