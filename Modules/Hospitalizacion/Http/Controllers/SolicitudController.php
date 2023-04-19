<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Hospitalizacion\Entities\HospDiagnosticoSolicitud;
use Modules\Hospitalizacion\Entities\HospSolicitud;
use Modules\Hospitalizacion\Http\Requests\HospSolicRequest;
use Modules\Hospitalizacion\Transformers\HospSolicResource;

class SolicitudController extends Controller
{
    public function filter()
    {
        $meta = array();
        $filter = "idTipoLocales='F' and idEstado=1";
        return $meta;
    }
    //records
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $records = $this->getRecords($request);
        return HospSolicResource::collection($records->paginate($per_page));
    }

    //getRecords
    private function getRecords($request)
    {
        $periodo = (perdiodohelper($request->all()))->getPeriod('Y-m-d');
        $d_start     = $periodo->start;
        $d_end       = $periodo->end;
        $query = HospSolicitud::with(['paciente.TipoDocIdentidad', 'servicio', 'especialista', 'cama_sgh.servicioUbicacionActual'])
            ->orderBy("fecha_hospitalizacion", "DESC");
        $query = $query->whereBetween('fecha_hospitalizacion', [$d_start, $d_end]);
        return $query;
    }
    //store
    public function store(HospSolicRequest $request)
    {
        $orden = new HospSolicitud();
        $request->merge(['especialista_id' => auth()->user()->IdEmpleado]);
        $orden->fill($request->all());
        $orden->save();
        $diagnosticos = collect($request->diagnosticos)->map(function ($item) {
            return new HospDiagnosticoSolicitud([
                'diagnostico_id' => $item['IdDiagnostico']
            ]);
        });
        $orden->diagnosticos()->saveMany($diagnosticos);
        return response()->json(new HospSolicResource($orden));
    }
    //print
    public function print(HospSolicitud $orden)
    {
        $orden = (new HospSolicResource($orden))->resolve();
        $pdf = mpdfclass(["margin_top" => 25, "margin_bottom" => 15, "format" => "A5", "title" => "ORDEN HOSPIZACION", 'orientation' => 'L']);
        $pdf->loadHeaderView('pdf.common.header_landscape');
        //$pdf->loadFooterView('pdf.common.footer_landscape');
        $pdf->loadView('hospitalizacion::pdf.orden', compact('orden'));
        $pdf->addView('hospitalizacion::pdf.orden', compact('orden'));
        return $pdf->stream();
    }
}
