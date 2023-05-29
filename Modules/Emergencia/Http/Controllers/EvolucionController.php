<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\EvolucionPrescripcion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EvolucionRequest;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\EvolucionStoreRequest;
use Modules\Emergencia\Http\Resources\EvolucionInfoResource;
use Modules\Emergencia\Http\Resources\EvolucionPrescripcionResource;
use Modules\Emergencia\Http\Resources\RecetaPreviaDetalleResource;
use Modules\Emergencia\Http\Resources\RecetaPreviaResource;
use Modules\Emergencia\Http\Resources\EvolucionResource;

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

        // $evolucion = Evolucion::where([
        //     'IdAtencion' => $request->IdAtencion,
        //     'SecuenciaEstancia' => $request->SecuenciaEstancia,
        // ])
        // ->with([
        //     'Servicio',
        //     'Medico.Empleado',

        //     'EvolucionDiagnosticos.Diagnostico',
        //     'EvolucionDiagnosticos.OrdenDx',
        //     'EvolucionDiagnosticos.SubClasificacionDx',

        //     'EvolucionDietas.TipoRacion',
        //     'EvolucionDietas.Consistencia',
        //     'EvolucionDietas.DietaTipo1',
        //     'EvolucionDietas.DietaTipo2',

        //     'RecetasFarm',
        //     'RecetasFarm.Estado',
        //     'RecetasFarm.PuntoCarga',
        //     'RecetasFarm.Detalles.Item',

        //     'RecetasServ',
        //     'RecetasServ.Estado',
        //     'RecetasServ.PuntoCarga',
        //     'RecetasServ.Detalles.Item',

        //     'Interconsultas.EspecialidadSolicitante',
        //     'Interconsultas.EspecialidadSolicitada',
        //     'Interconsultas.MedicoSolicitante.Empleado',
        //     'Interconsultas.InterconsultaDiagnosticos.Diagnostico',

        //     'SignoVital',
        // ])
        // ->orderBy('Fecha', 'desc')
        // ->get()
        // ;
        // return new EvolucionInfoResource($evolucion);

    }

    public function indexOld(Request $request)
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
            'medico',
            'servicio',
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

                'EvolucionPrescripciones',

                'EvolucionInterconsultas.EspecialidadSolicitante',
                'EvolucionInterconsultas.EspecialidadSolicitada',
                'EvolucionInterconsultas.MedicoSolicitante.Empleado',
                'EvolucionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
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
            // return response()->json(['data' => $data]);
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function historialPrescripciones(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = EvolucionPrescripcion::whereHas('evolucion', function ($query) use ($request) {
            $query->where('IdAtencion', $request->IdAtencion);
        })
        ->with(['evolucion' => function($query){
            return $query->with(['medico.empleado']);
        }])
        ->get()
        ->sortByDesc('evolucion.Fecha');

        return EvolucionPrescripcionResource::collection($data);


        // $data = Evolucion::whereHas('prescripcion')
        // ->with([
        //     'prescripcion',
        //     'medico.empleado',
        // ])->where('IdAtencion', $request->IdAtencion)
        // ->orderBy('Fecha', 'desc')
        // ->get();
        // return EvolucionPrescripcionHistorialResource::collection($data);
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

    public function historia(Request $request, Evolucion $evolucion)
    {
        $viewHeader = view('emergencia::reports.evolucion.header')->render();
        $viewFooter = view('emergencia::reports.evolucion.footer')->render();
        // return $viewHeader;

        $view = view('emergencia::reports.evolucion.index', compact('evolucion'))->render();
        // return $view;

        if($request->format=='html') {
            return $view;
        }

        // $pdf = \SnappyPDF::loadHTML($view);
        // $pdf->setOptions([
        //     'margin-top' => 5,
        //     'margin-left' => 5,
        //     'margin-right' => 5,
        //     'header-html' => $viewHeader,
        // ]);
        // return $pdf->inline();

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '40mm');
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->setOption('footer-html', $viewFooter);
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
}
