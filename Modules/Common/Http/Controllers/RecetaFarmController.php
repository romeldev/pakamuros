<?php

namespace Modules\Common\Http\Controllers;

use App\Services\Jasper;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalleFarm;
use App\SIGH\Models\Common\RecetaDetalleItem;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Requests\RecetaFarmDestroyRequest;
use Modules\Common\Http\Requests\RecetaFarmRequest;

class RecetaFarmController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'IdEvolucion' => 'nullable',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = RecetaFarm::with([
            'detalles.diagnostico',
            'detalles.item',
            'servicio',
            'medico',
            'estado',
        ])
        ->whereHas('atencion', function ($query) use ($request) {
            $query->where('IdAtencion', $request->IdAtencion);
        })
        ->when($request->IdEvolucion, function ($query) use ($request) {
            $query->where('IdEvolucion', $request->IdEvolucion);
        })
        ->orderby('FechaReceta', 'desc')
        ->get();

        return RecetaFarmResource::collection($data);
    }

    public function store(RecetaFarmRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $receta = (new RecetaFarm())->saveData($request);
            DB::connection('sigh')->commit();
            return RecetaFarmResource::collection($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RecetaFarmRequest $request, RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $receta = $recetaFarm->saveData($request);
            DB::connection('sigh')->commit();
            return RecetaFarmResource::collection($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(RecetaFarm $recetaFarm)
    {
        return new RecetaFarmResource($recetaFarm);
    }

    public function destroy(RecetaFarmDestroyRequest $request, RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaFarm->removeData();
            // return response()->json(['deleted' => true]);
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $recetaFarm->idReceta, 'RecetaCabecera', deviceName(), $recetaFarm->toArray() );
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function anular(RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaFarm->anularData();
            Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $recetaFarm->idReceta, 'RecetaCabecera', deviceName(), $recetaFarm->toArray() );
            DB::connection('sigh')->commit();
            return new RecetaFarmResource($recetaFarm);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticketOld(RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;
        $title = $receta->IdPuntoCarga==5? 'RECETA MEDICA': 'SOLICITUD MEDICA';
        $subTitle = $receta->IdPuntoCarga==5? 'Receta': 'Solicitud';
        $view = view('emergencia::tickets.receta', compact('subTitle', 'title', 'receta'))->render();
        // return $view;
        return TicketGenerator::make($view, 80, 90);
    }

    public function indicaciones(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;
        $view = view('emergencia::tickets.receta-indicaciones', compact('receta'))->render();

        if($request->format=='html'){
            return $view;
        }
        return TicketGenerator::make($view, 80, 90);
    }

    public function prescripcion(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;

        $template = 'common::reports.receta.medicamentos';

        if($receta->EsRecetaEspecial) 
            $template = 'common::reports.receta.especial';

        if($receta->IdTipoRecetaAtencion == Receta::RECETA_SOLICITUD_DISPOSITIVOS) 
            $template = 'common::reports.receta.solicitud-dispositivos-medicos';
        
        if($receta->IdTipoRecetaAtencion == Receta::RECETA_DOSIS_UNITARIA) 
            $template = 'common::reports.receta.dosis-unitaria';

        $view = view($template, compact('receta'))->render();

        if($request->format=='html'){
            return $view;
        }

        $pdf = \SnappyPDF::loadHTML($view);
        $pdf->setOptions([
            'margin-top' => 5,
            'margin-left' => 5,
            'margin-right' => 5,
            'page-size' => $receta->IdTipoRecetaAtencion == Receta::RECETA_SOLICITUD_DISPOSITIVOS ? 'A5' : 'A4'
        ]);

        return $pdf->inline();
    }


    public function prescripcionNew(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;

        $receta->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
            'Atencion.AtencionDiagnosticos.SubClasificacionDx',
            'Detalles.Diagnostico',
            'Detalles.Item',
        ]);

        $view = view('common::reports.receta-unica.index', compact('receta'))->render();
        $header = view('common::reports.receta-unica.header', compact('receta'))->render();
        $footer = view('common::reports.receta-unica.footer', compact('receta'))->render();

        if($request->format=='html') return $view;

        if($request->format=='html-header') return $header;
        
        if($request->format=='html-footer') return $footer;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('footer-line', false);
        $pdf->setOption('margin-bottom', '40mm');
        $pdf->setOption('header-html', $header);
        $pdf->setOption('footer-html', $footer);
        $pdf->loadHTML($view);
        return $pdf->inline("RECETA.pdf");
    }

    public function formatoIndicaciones(Request $request, RecetaFarm $recetaFarm)
    {
        $receta  = $recetaFarm;
        $receta->load([
            'Detalles.Item',
        ]);
        $view = view('common::reports.receta-unica.indicaciones', compact('receta'))->render();

        if($request->format=='html'){
            return $view;
        }
        return TicketGenerator::make($view, 80, 90);
    }

    public function prescripcionOld(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;


        $receta->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
            'Atencion.AtencionDiagnosticos.SubClasificacionDx',
        ]);

        // dd($receta->toArray());



        // $view = view('common::reports.receta.medicamentos', compact('receta'))->render();
        // $view = view('common::reports.receta.receta-unica-medicamentos', compact('receta'))->render();
        $view = view('common::reports.receta-unica.index', compact('receta'))->render();
        if($request->format=='html'){
            return $view;
        }

        $pdf = \SnappyPDF::loadHTML($view);

        $pdf->setOptions([
            'margin-top' => 5,
            'margin-left' => 5,
            'margin-right' => 5,
        ]);
        return $pdf->inline();
    }


    public function receta(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;
        $view = view('common::reports.receta.receta', compact('receta'))->render();
        if($request->format=='html') return $view;
        
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function reporteRecetaPsico(Request $request, $codigo)
    {
        $estab = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();


        // dd($estab->Distrito->Descripcion);

        $parts = explode('-', $codigo);

        $detalle = RecetaDetalleFarm::where('idReceta', $parts[0])
            ->where('idItem', $parts[1])
            ->first();


        $view = view('common::reports.receta.receta-psico', compact('detalle', 'estab'))->render();
        if($request->format=='html') return $view;

        // $pdf = \App::make('snappy.pdf.wrapper');
        // $pdf->setOption('margin-top', '30mm');
        // $pdf->setOption('margin-left', '15mm');
        // $pdf->setOption('margin-right', '15mm');
        // $pdf->setOption('margin-bottom', '30mm');
        // $pdf->setOption('footer-left', $atencion->MedicoEgreso->Empleado->ApellidosNombres);
        // $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        // $pdf->loadHTML($view);
        // return $pdf->inline();
      
    }
}
