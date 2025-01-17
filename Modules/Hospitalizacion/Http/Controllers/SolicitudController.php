<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Hospitalizacion\Entities\HospSolicitud;
use Modules\Hospitalizacion\Http\Requests\HospSolicRequest;
use Modules\Hospitalizacion\Http\Resources\HospSolicResource;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        //VALIDATE IF HAVE BuscarTexto SHOULD HAVE BuscarPor
        $request->validate(
            ['BuscarPor' => $request->BuscarTexto ? 'required' : ''],
            ['BuscarPor.required' => 'Debe seleccionar filtro de búsqueda']
        );
        $per_page = $request->per_page ?? 10;
        $records = $this->getRecords($request);
        return HospSolicResource::collection($records->paginate($per_page));
    }

    //store
    public function store(HospSolicRequest $request)
    {
        DB::beginTransaction();
        try {
            $orden = new HospSolicitud();

            $user_id = auth()->user()->IdEmpleado;
            $orden->saveData($request);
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
            $solicitud->saveData($request);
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
        $html = view('hospitalizacion::pdf.orden', compact('orden'))->render();
        $pdf->loadHTML($html);
        $pdf->loadHTML('<pagebreak>');
        $pdf->loadHTML($html);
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

    //getRecords
    private function getRecords($request)
    {
        $query = HospSolicitud::with([
            'paciente.TipoDocIdentidad',
            'servicio',
            'especialista',
            'atencion',
            'diagnosticosPivot.diagnostico',
            'atencion.fuenteFinanciamiento',
            'paciente.tipoSexo',
            'firma',
            'atencion.fuenteFinanciamiento_sgh'
        ])
            ->withCount('solicitudesSalaOperacion')
            ->when($request->BuscarTexto, function ($query, $value) use ($request) {
                ($request->BuscarPor == 'NroCuenta') && $query->whereHas('atencion', function ($query) use ($value) {
                    $query->where('IdCuentaAtencion', $value);
                });
                ($request->BuscarPor == 'NroDocumento') && $query->whereHas('paciente', function ($query) use ($value) {
                    $query->where('NroDocumento', $value);
                });
                ($request->BuscarPor == 'NroHistoriaClinica') && $query->whereHas('paciente', function ($query) use ($value) {
                    $query->where('NroHistoriaClinica', $value);
                });
                ($request->BuscarPor == 'ApellidosNombres') && $query->whereHas('paciente', function ($query) use ($value) {
                    $query->LikeFullName($value);
                });
            })
            ->orderBy("fecha_hospitalizacion", "ASC");
        isset($request->user_id) && $query->where('especialista_id', $request->user_id);
        isset($request->srv_origen_id) && $query->where('servicio_id', $request->srv_origen_id);
        isset($request->srv_dest_id) && $query->where('serv_dest_id', $request->srv_dest_id);
        isset($request->fechaInicio) && $query->whereDate('fecha_hospitalizacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fecha_hospitalizacion', '<=', $request->fechaFin);
        return $query;
    }
}
