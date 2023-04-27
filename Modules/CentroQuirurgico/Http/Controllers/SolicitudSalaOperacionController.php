<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\Models\Auditoria;
use Modules\CentroQuirurgico\Models\SolicitudSalaOperacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Requests\SolicSalaOpeRequest;
use Modules\CentroQuirurgico\Http\Resources\SolicitudSalaOperacionListResource;
use Modules\CentroQuirurgico\Http\Resources\SolicitudSalaOperacionResource;
use Modules\CentroQuirurgico\Models\DiagnosticoSolicitudSalaOperacion;
use Modules\CentroQuirurgico\Models\IntervencionSolicitudSalaOperacion;

class SolicitudSalaOperacionController extends Controller
{

    public function filter()
    {
        $data = [];
        response()->json($data);
    }

    public function records(Request $request)
    {
        $records = $this->getData($request);
        return SolicitudSalaOperacionListResource::collection($records->paginate());
    }

    public function show($id)
    {
        $solic = SolicitudSalaOperacion::with([
            'paciente.TipoDocIdentidad', 'servicio', 'especialista', 'diagnosticos', 'comorbilidades', 'intervencionesPivot.producto'
        ])->findOrFail($id);
        return response()->json(new SolicitudSalaOperacionResource($solic));
    }

    private function getData($request)
    {
        $periodo = (perdiodohelper($request->all()))->getPeriod('Y-m-d');
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $query = SolicitudSalaOperacion::with([
            'paciente.TipoDocIdentidad', 'servicio', 'especialista'
        ])->orderBy("fecha_estimada_qx", "ASC");
        $query = $query->whereBetween('fecha_estimada_qx', [$d_start, $d_end]);
        return $query;
    }

    //store
    public function store(SolicSalaOpeRequest $request)
    {
        $solic = new SolicitudSalaOperacion();
        $user_id = auth()->user()->IdEmpleado;
        $request->merge(['usuario_id' => $user_id]);
        $solic->fill($request->all());
        $solic->save();
        $callDiag = function ($item){
            return $item['IdDiagnostico'];
        };
        $diagnosticos = collect($request->diagnosticos)->map($callDiag);
        $solic->diagnosticos()->sync($diagnosticos->toArray());
        $comorbilidades = collect($request->comorbilidades)->map($callDiag);
        $solic->comorbilidades()->sync($comorbilidades->toArray());
        $intervenciones = collect($request->intervenciones)->map(function ($item) {
            return new IntervencionSolicitudSalaOperacion([
                'producto_id' => $item['IdProducto'],
                'CodigoCIE10' => trim($item['CodigoCIE10']),
            ]);
        });
        $solic->intervencionesPivot()->saveMany($intervenciones);
        Auditoria::Registrar($user_id, 'cqx_solicitud_sala_operaciones', 'Registrar', $solic->id, $request->ip());
        return response()->json(new SolicitudSalaOperacionResource($solic));
    }
    //store
    public function update(SolicitudSalaOperacion $solicitud, SolicSalaOpeRequest $request)
    {
        $user_id = auth()->user()->IdEmpleado;
        // $request->merge(['usuario_id' => $user_id]);
        $solicitud->fill($request->all());
        $solicitud->save();
        $callDiag = function ($item){
            return $item['IdDiagnostico'];
        };
        $diagnosticos = collect($request->diagnosticos)->map($callDiag);
        $solicitud->diagnosticos()->sync($diagnosticos->toArray());
        $comorbilidades = collect($request->comorbilidades)->map($callDiag);
        $solicitud->comorbilidades()->sync($comorbilidades->toArray());
        $intervenciones = collect($request->intervenciones)->map(function ($item) {
            return new IntervencionSolicitudSalaOperacion([
                'producto_id' => $item['IdProducto'],
                'CodigoCIE10' => trim($item['CodigoCIE10']),
            ]);
        });
        $solicitud->intervencionesPivot()->delete();
        $solicitud->intervencionesPivot()->saveMany($intervenciones);
        Auditoria::Registrar($user_id, 'cqx_solicitud_sala_operaciones', 'Actualizar', $solicitud->id, $request->ip());
        return response()->json(new SolicitudSalaOperacionResource($solicitud));
    }

    public function print(SolicitudSalaOperacion $solicitud, Request $request)
    {
        $solicitud = (new SolicitudSalaOperacionResource($solicitud))->resolve();
        $diagnosticos = $solicitud['diagnosticos'];
        if (isset($request->tipo) && $request->tipo == 'consentimiento') {
            $pdf = mpdfclass(["margin_top" => 25, "margin_bottom" => 15]);
            $pdf->loadHeaderView('pdf.common.header_landscape');

            $pdf->loadView('centroquirurgico::pdf.salaOperacion.consentimiento', compact('solicitud'));
            // return view('centroquirurgico::pdf.salaOperacion.consentimiento', compact('solicitud'));
            // $pdf->addView('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            return $pdf->stream();
        } else {
            $pdf = mpdfclass(["margin_top" => 25, "margin_bottom" => 15, "format" => "A5", "title" => "SOLICITUD SALA OPEREACIONES", 'orientation' => 'L']);
            $pdf->loadHeaderView('pdf.common.header_landscape');

            $pdf->loadView('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            $pdf->addView('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            return $pdf->stream();
        }
    }
}
