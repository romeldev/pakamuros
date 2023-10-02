<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Hospitalizacion\Entities\HospDiagnosticoSolicitud;
use Modules\Hospitalizacion\Entities\HospSolicitud;
use Modules\Hospitalizacion\Http\Requests\HospSolicRequest;
use Modules\Hospitalizacion\Http\Resources\HospSolicResource;
use Mpdf\Tag\B;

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
        $query = HospSolicitud::with([
            'paciente.TipoDocIdentidad', 'servicio', 'especialista',
            'diagnosticosPivot.diagnostico',
        ])
            ->withCount('solicitudesSalaOperacion')
            ->orderBy("fecha_hospitalizacion", "ASC");
        $query->whereBetween('fecha_hospitalizacion', [$d_start, $d_end]);
        isset($request->paciente_id) && $query->where('paciente_id', $request->paciente_id);
        isset($request->user_id) && $query->where('especialista_id', $request->user_id);
        isset($request->srv_origen_id) && $query->where('servicio_id', $request->srv_origen_id);
        isset($request->srv_dest_id) && $query->where('serv_dest_id', $request->srv_dest_id);
        return $query;
    }
    //store
    public function store(HospSolicRequest $request)
    {
        DB::beginTransaction();
        try {
            $orden = new HospSolicitud();
            $user_id = auth()->user()->IdEmpleado;
            $request->merge(['especialista_id' => $user_id]);
            $orden->fill($request->all());
            $orden->save();
            $diagnosticos = collect($request->diagnosticos)->map(function ($item) {
                return new HospDiagnosticoSolicitud([
                    'diagnostico_id' => $item['IdDiagnostico']
                ]);
            });
            $orden->diagnosticosPivot()->saveMany($diagnosticos);
            Auditoria::Registrar($user_id, 'hosp_solicitudes', 'Registrar', $orden->id, $request->ip());
            DB::commit();
            return response()->json(new HospSolicResource($orden));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json(['error' => $th->getMessage()], 422);
        }
    }
    //update
    public function update(HospSolicRequest $request, HospSolicitud $solicitud)
    {
        DB::beginTransaction();
        try {

            $user_id = auth()->user()->IdEmpleado;
            // $solicitud->especialista_id = $user_id;
            $solicitud->servicio_id = $request->servicio_id;
            $solicitud->serv_dest_id = $request->serv_dest_id;
            $solicitud->fecha_hospitalizacion = $request->fecha_hospitalizacion;
            $solicitud->hora_hospitalizacion = $request->hora_hospitalizacion;
            $solicitud->fecha_estimada_qx = $request->fecha_estimada_qx;
            $solicitud->telefono_apoderado = $request->telefono_apoderado;
            $solicitud->apoderado = $request->apoderado;
            $solicitud->save();
            //update diagnosticos
            $solicitud->diagnosticosPivot()->delete();
            $diagnosticos = collect($request->diagnosticos)->map(function ($item) {
                return new HospDiagnosticoSolicitud([
                    'diagnostico_id' => $item['IdDiagnostico']
                ]);
            });
            $solicitud->diagnosticosPivot()->saveMany($diagnosticos);
            Auditoria::Registrar($user_id, 'hosp_solicitudes', 'Editar', $solicitud->id, $request->ip());
            DB::commit();
            return response()->json(new HospSolicResource($solicitud));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json(['error' => $th->getMessage()], 422);
        }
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

    public function destroy(HospSolicitud $solicitud)
    {
        DB::beginTransaction();
        try {
            $ssop = $solicitud->solicitudesSalaOperacion;
            if ($ssop->count() > 0) {
                return response()->json(['error' => 'No se puede eliminar la solicitud, ya que tiene SSOP asociada'], 422);
            }
            $atencion_id = $solicitud->atencion_id;
            $solicitud->diagnosticosPivot()->delete();
            $solicitud->delete();
            auditStore($solicitud, 'Eliminar', $solicitud->id, "IdAtencion:$atencion_id");
            DB::commit();
            return response()->json("Ok");
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json(['error' => $th->getMessage()], 422);
        }
    }
}
