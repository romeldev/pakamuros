<?php

namespace Modules\Common\Http\Controllers;

use App\Services\Jasper;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Illuminate\Support\Facades\Validator;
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
            // return new RecetaFarmResource($receta);
            DB::connection('sigh')->commit();
            return new RecetaFarmResource($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RecetaFarmRequest $request, RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaFarm->saveData($request);
            // return new RecetaFarmResource($recetaFarm);
            DB::connection('sigh')->commit();
            return new RecetaFarmResource($recetaFarm);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(RecetaFarm $recetaFarm)
    {
        return new RecetaFarmResource($recetaFarm);
    }

    public function destroy(RecetaFarm $recetaFarm)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaFarm->removeData();
            // return response()->json(['deleted' => true]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticket(RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;
        $title = $receta->IdPuntoCarga==5? 'RECETA MEDICA': 'SOLICITUD MEDICA';
        $subTitle = $receta->IdPuntoCarga==5? 'Receta': 'Solicitud';
        $view = view('emergencia::tickets.receta', compact('subTitle', 'title', 'receta'))->render();
        // return $view;
        return TicketGenerator::make($view, 80, 90);
    }

    public function prescripcion(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;
        $view = view('common::reports.receta.medicamentos', compact('receta'))->render();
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

    public function prescripcion2(Request $request, RecetaFarm $recetaFarm)
    {
        $receta = $recetaFarm;
        $view = view('common::reports.prescripcion.index', compact('receta'))->render();

        if($request->format=='html'){
            return $view;
        }

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        $pdf->loadHTML($view);
        return $pdf->stream("RECETA.pdf");

        // $pdf = \SnappyPDF::loadHTML($view);
        // $pdf->setOptions([
        //     'margin-top' => 5,
        //     'margin-left' => 5,
        //     'margin-right' => 5,
        //     'margin-bottom' => 10,
        //     'footer-html' => '<span></span>',
        //     'footer-line' => false,
        // ]);

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
