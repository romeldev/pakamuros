<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\Services\Ticket;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\ConsultaExterna\Http\Requests\TerapiaOrdenRequest;
use Modules\ConsultaExterna\Http\Resources\TerapiaOrdenInfoResource;
use Modules\ConsultaExterna\Http\Resources\TerapiaOrdenListResource;
use Modules\ConsultaExterna\Http\Resources\TerapiaOrdenResource;
use Modules\ConsultaExterna\Models\TerapiaOrden;

class TerapiaOrdenController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = TerapiaOrden::query()
        ->where('IdAtencion', $request->IdAtencion)
        ->orderBy('IdOrden', 'desc')
        ->with([
            'Terapia',
            'TipoTerapia',
        ])
        ->get();

        return TerapiaOrdenResource::collection($data);
    }

    public function store(TerapiaOrdenRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaOrden = (new TerapiaOrden())->saveData($request);
            // return new TerapiaOrdenResource($terapiaOrden);
            DB::connection()->commit();
            return new TerapiaOrdenResource($terapiaOrden);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TerapiaOrdenRequest $request, TerapiaOrden $terapiaOrden)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaOrden->saveData($request);
            // return new TerapiaOrdenResource($terapiaOrden);
            DB::connection()->commit();
            return new TerapiaOrdenResource($terapiaOrden);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TerapiaOrden $terapiaOrden)
    {
        return new TerapiaOrdenInfoResource($terapiaOrden);
    }

    public function destroy(TerapiaOrden $terapiaOrden)
    {
        DB::beginTransaction();
        try {
            $terapiaOrden->removeData();
            // return response()->json(['deleted' => true]);
            DB::commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateEstado(TerapiaOrdenRequest $request, TerapiaOrden $terapiaOrden)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaOrden->update([
                'Estado' => $request->Estado,
                'Evolucion' => $request->Evolucion,
                'Observacion' => $request->Observacion,
            ]);
            // return new TerapiaOrdenListResource($terapiaOrden);
            DB::connection()->commit();
            return new TerapiaOrdenListResource($terapiaOrden);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function hojaMedico(TerapiaOrden $terapiaOrden)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('consultaexterna::reports.terapiaOrden.hoja_medico', compact('terapiaOrden'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function ticketMedico(TerapiaOrden $terapiaOrden)
    {
        $view = view('consultaexterna::reports.terapiaOrden.ticket_medico', compact('terapiaOrden'))->render();
        // return $view;
        return Ticket::generate($view, 76, null, 'Triaje.pdf');
    }

    public function hojaTecnologo(TerapiaOrden $terapiaOrden)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('consultaexterna::reports.terapiaOrden.hoja_tecnologo', compact('terapiaOrden'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function ordenes(Request $request)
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
        ->when($request->IdAtencion, function($q) use ($request) {
            $q->where('IdAtencion', $request->IdAtencion);
        })
        ->with([
            'Terapia.TipoTerapia',
            'Sesiones',
            'Atencion.Paciente',
            'Medico',
            'Servicio',
            'Sesiones',
        ])
        ->paginate($request->itemsPerPage?? 10);

        return TerapiaOrdenListResource::collection($data);
    }

    public function updateEnSession(TerapiaOrdenRequest $request, TerapiaOrden $terapiaOrden)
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
}
