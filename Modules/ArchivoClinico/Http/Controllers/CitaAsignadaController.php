<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Events\CitaAsignadaEvent;
use Modules\ArchivoClinico\Models\CitaAsignada as BaseModel;
use Modules\ArchivoClinico\Http\Resources\CitaAsignadaRes;
use Modules\ArchivoClinico\Models\CitaAsignada;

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

    public function update(Request $request, BaseModel $citaAsignada)
    {
        $citaAsignada->estado_busqueda_id = $request->estado_busqueda_id;
        $callback = function (&$data, $needle, $value = null) use ($request) {
            if (!isset($data->$needle)) {
                $data->$needle = $value ?? $request->$needle;
            }
        };
        $callback($citaAsignada, 'empleado_id', auth()->user()->IdEmpleado);
        $callback($citaAsignada, 'gestion_id');
        $citaAsignada->save();
        event(new CitaAsignadaEvent($citaAsignada, 'update'));
        return response()->json($citaAsignada, 200);
    }

    private function getData($request)
    {
        $query = BaseModel::with(['empleado', 'digito', 'estadoBusqueda', 'empleado'])
            ->orderBy('fecha_cita', 'desc')->orderBy('hora_cita', 'desc');
        isset($request->digitos_id) && $query->whereHas('digito', function ($q) use ($request) {
            $q->whereIn('id', $request->digitos_id);
        });
        isset($request->hc) && $query->where('hc', $request->hc);
        isset($request->fecha_cita) && $query->whereDate('fecha_cita', $request->fecha_cita);
        isset($request->estado_id) && $query->where('estado_busqueda_id', $request->estado_id);
        isset($request->empleado_id) && $query->where('empleado_id', $request->empleado_id);
        return $query;
    }
}
