<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Cita;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Events\CitaAsignadaEvent;
use Modules\ArchivoClinico\Models\CitaAsignada as BaseModel;
use Modules\ArchivoClinico\Http\Resources\CitaAsignadaRes;
use Modules\ArchivoClinico\Models\CitaAsignada;
use Modules\ArchivoClinico\Models\MotivoHCNoUbicada;

class CitaAsignadaController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate();
        return CitaAsignadaRes::collection($records);
    }

    public function show(BaseModel $archivero)
    {
        $record = new CitaAsignadaRes($archivero);
        return response()->json($record, 200);
    }

    public function store(Request $request){
        $d_init = $request->fecha_inicial;
        $d_end = $request->fecha_final;
        $citas = Cita::with('paciente')->whereDate('Fecha', '>=', $d_init)->whereDate('Fecha', '<=', $d_end)->get();
        foreach ($citas as $cita) {
            $citaAsig = CitaAsignada::NewFromCita($cita);
            event(new CitaAsignadaEvent($citaAsig));
        }
        auditStore("CitasAsignadas", "CREAR", 0, "Citas asignadas regeneradas desde $d_init hasta $d_end");
        return response()->json("Ok", 200);
    }

    public function update(Request $request, BaseModel $citaAsignada)
    {
        $json = ['estado' => $citaAsignada->estado_busqueda_id];
        $citaAsignada->estado_busqueda_id = $request->estado_busqueda_id;
        $callback = function (&$data, $needle, $value = null) use ($request) {
            if (!isset($data->$needle)) {
                $data->$needle = $value ?? $request->$needle;
            }
        };
        $callback($citaAsignada, 'empleado_id', auth()->user()->IdEmpleado);
        $callback($citaAsignada, 'gestion_id');
        if ($request->estado_busqueda_id === 3) {
            $citaAsignada->motivo_hc_no_ubicada_id = $request->motivo_hc_no_ubicada_id;
            $json['motivo'] = $citaAsignada->motivo_hc_no_ubicada_id;
        } else {
            $citaAsignada->motivo_hc_no_ubicada_id = null;
        }
        $citaAsignada->save();
        auditStore("CitasAsignadas", "ACTUALIZAR", $citaAsignada->id, json_encode($json));
        event(new CitaAsignadaEvent($citaAsignada, 'update'));
        return response()->json($citaAsignada, 200);
    }

    private function getData($request)
    {
        $query = BaseModel::with(['empleado', 'digito', 'estadoBusqueda', 'empleado','lastMovimiento.destino'])
            ->orderBy('fecha_cita', 'desc')->orderBy('hora_cita', 'desc');
        isset($request->digitos_id) && $query->whereHas('digito', function ($q) use ($request) {
            $q->whereIn('id', $request->digitos_id);
        });
        isset($request->hc) && $query->where('hc', $request->hc);
        isset($request->fecha_cita) && $query->whereDate('fecha_cita', $request->fecha_cita);
        isset($request->estado_id) && $query->where('estado_busqueda_id', $request->estado_id);
        isset($request->empleado_id) && $query->where('empleado_id', $request->empleado_id);
        isset($request->servicio_id) && $query->where('servicio_id', $request->servicio_id);
        if(isset($request->turno)){
            if($request->turno === 'M'){
                $query->whereTime('hora_cita', '<=', '14:00:00');
            }else{
                $query->whereTime('hora_cita', '>=', '13:00:00');
            }
        }
        return $query;
    }

    public function motivoStore(Request $request){
        $userId = auth()->user()->IdEmpleado;
        $request->merge(['empleado_id' => $userId]);
        $store = MotivoHCNoUbicada::create($request->all());
        return response()->json("Ok", 200);
    }
}
