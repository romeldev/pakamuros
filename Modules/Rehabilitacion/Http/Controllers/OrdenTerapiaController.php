<?php

namespace Modules\Rehabilitacion\Http\Controllers;

use App\Services\Ticket;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\TriajeCe;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Rehabilitacion\Http\Requests\OrdenTerapiaEstadoRequest;
use Modules\Rehabilitacion\Http\Requests\OrdenTerapiaRequest;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaInfoResource;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaListResource;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaResource;
use Modules\Rehabilitacion\Models\OrdenTerapia;

class OrdenTerapiaController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = OrdenTerapia::query()
        ->where('IdAtencion', $request->IdAtencion)
        ->orderBy('IdOrdenTerapia', 'desc')
        ->with([
            'Terapia',
            'Procedimientos',
        ])
        ->get();

        return OrdenTerapiaResource::collection($data);
    }

    public function store(OrdenTerapiaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $ordenTerapia = (new OrdenTerapia())->saveData($request);
            // return new OrdenTerapiaResource($ordenTerapia);
            DB::connection()->commit();
            return new OrdenTerapiaResource($ordenTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(OrdenTerapiaRequest $request, OrdenTerapia $ordenTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $ordenTerapia->saveData($request);
            // return new OrdenTerapiaResource($ordenTerapia);
            DB::connection()->commit();
            return new OrdenTerapiaResource($ordenTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(OrdenTerapia $ordenTerapia)
    {
        return new OrdenTerapiaInfoResource($ordenTerapia);
    }

    public function destroy(OrdenTerapia $ordenTerapia)
    {
        DB::beginTransaction();
        try {
            $ordenTerapia->removeData();
            // return response()->json(['deleted' => true]);
            DB::commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateEstado(OrdenTerapiaEstadoRequest $request, OrdenTerapia $ordenTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $ordenTerapia->update([
                'Estado' => $request->Estado,
                'Evolucion' => $request->Evolucion,
                'Observacion' => $request->Observacion,
            ]);
            // return new OrdenTerapiaListResource($ordenTerapia);
            DB::connection()->commit();
            return new OrdenTerapiaListResource($ordenTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function hojaMedico(OrdenTerapia $ordenTerapia)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('rehabilitacion::reports.ordenTerapia.hoja_medico', compact('ordenTerapia'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function ticketMedico(Request $request, OrdenTerapia $ordenTerapia)
    {
        $usuarioImprime = auth()->user();
        $usuarioImprime = $usuarioImprime? $usuarioImprime->Nombres.' '.$usuarioImprime->ApellidoPaterno: 'Desconocido';

        $view = view('rehabilitacion::reports.ordenTerapia.ticket_medico', compact('ordenTerapia', 'usuarioImprime'))->render();

        if( $request->format=='html' ) return $view;

        return TicketGenerator::make($view, 80, 90);
    }

    public function hojaTecnologo(OrdenTerapia $ordenTerapia)
    {
        $view = view('rehabilitacion::reports.ordenTerapia.hoja_tecnologo', compact('ordenTerapia'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function ordenesTerapia(Request $request)
    {
        $data = OrdenTerapia::query()
        ->with([
            'Terapia',
            'Procedimientos',
            'Sesiones',
            'Atencion.Paciente',
            'Medico',
        ])
        ->where('IdOrdenTerapia', $request->IdOrdenAsociada)
        ->orderBy('IdOrdenTerapia', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return OrdenTerapiaListResource::collection($data);
    }

    public function ordenes(Request $request)
    {
        $data = OrdenTerapia::query()
        ->when($request->BuscarPor=='NroOrden' && $request->BuscarTexto, function($q) use ($request) {
            $q->where('IdOrdenTerapia', $request->BuscarTexto);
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
            'Terapia',
            'Procedimientos',
            'Sesiones',
            'Atencion.Paciente',
            'Medico',
        ])
        ->orderBy('IdOrdenTerapia', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return OrdenTerapiaListResource::collection($data);
    }

    public function updateEnSession(OrdenTerapiaRequest $request, OrdenTerapia $ordenTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $ordenTerapia->update([
                'Estado' => $request->Estado,
                'Evolucion' => $request->Evolucion?? null,
                'Observacion' => $request->Observacion?? null,
            ]);
            // return new OrdenTerapiaInfoResource($ordenTerapia);
            DB::connection()->commit();
            return new OrdenTerapiaInfoResource($ordenTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function triajeCE(OrdenTerapia $ordenTerapia)
    {
        $IdPaciente = $ordenTerapia->Atencion->IdPaciente;
        $hoy = now()->format('Y-m-d');

        // $hoy = '2023-05-31';
        // $IdPaciente = 5224;

        $triajeCe = TriajeCe::whereRaw("CONVERT(varchar(10), TriajeFecha, 120) = '$hoy'")
        ->whereHas('Atencion', function($q) use ($IdPaciente){
            $q->where('IdPaciente', $IdPaciente);
        })
        ->with('Atencion')
        ->first()
        ;

        $data = null;
        if($triajeCe){
            $data = [
                'Temp' => $triajeCe->TriajeTemperatura,
                'Peso' => $triajeCe->TriajePeso,
                'Talla' => $triajeCe->TriajeTalla,
                'Pulso' => $triajeCe->TriajePulso,
                'Sato2' => $triajeCe->TriajeSaturacion,
                'Fc' => $triajeCe->TriajeFrecCardiaca,
                'Fr' => $triajeCe->TriajeFrecRespiratoria,
                'Presion' => $triajeCe->TriajePresion,
            ];
        }

        return response()->json(['data' => $data]);
    }
}
