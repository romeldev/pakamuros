<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\ConsultaExterna\Http\Requests\TerapiaOrdenRequest;
use Modules\ConsultaExterna\Http\Resources\TerapiaOrdenInfoResource;
use Modules\ConsultaExterna\Http\Resources\TerapiaOrdenResource;
use Modules\ConsultaExterna\Models\TerapiaOrden;

class TerapiaOrdenController extends Controller
{
    public function index(Request $request)
    {
        $data = TerapiaOrden::query()
        ->when($request->BuscarPor=='NroOrden' && $request->BuscarTexto, function($q) use ($request) {
            $q->where('IdOrden', $request->BuscarTexto);
        })
        ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Atencion', function($q) use ($request) {
                $q->where('IdCuentaAtencion', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Atencion.Paciente', function($q) use ($request) {
                $q->where('NroDocumento', $request->BuscarTexto);
            });
        })
        ->with([
            'TerapiaPlan',
            'Terapia.TipoTerapia',
            'Sesiones',
            'Atencion.Paciente',
        ])
        ->paginate($request->itemsPerPage?? 10);

        return TerapiaOrdenResource::collection($data);
    }

    public function show(TerapiaOrden $terapiaOrden)
    {
        return new TerapiaOrdenInfoResource($terapiaOrden);
    }

    public function update(TerapiaOrdenRequest $request, TerapiaOrden $terapiaOrden)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaOrden->update([
                'Estado' => $request->Estado,
                'Evolucion' => $request->Evolucion?? null,
                'Observacion' => $request->Observacion?? null,
            ]);
            // return new TerapiaOrdenInfoResource($terapiaOrden);
            DB::connection()->commit();
            return new TerapiaOrdenInfoResource($terapiaOrden);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(TerapiaOrden $terapiaOrden)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('consultaexterna::reports.terapiaOrden.report', compact('terapiaOrden'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
