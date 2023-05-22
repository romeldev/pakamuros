<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\Models\Atencion;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ConsultaExterna\Http\Resources\OrdenMedicaResource;

class OrdenesMedicasController extends Controller
{
    public function filter(Request $request)
    {
        $data = [];
        $data['especialistas'] = User::IsMedico()->DisplaySelect();
        return response()->json($data);
    }

    public function records(Request $request)
    {
        $raw = $this->getRecords($request);
        return OrdenMedicaResource::collection($raw->paginate());
    }

    private function getRecords($request)
    {
        $periodo = perdiodohelper($request->all())->getPeriod('Y-m-d');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = Atencion::with(['paciente', 'medico.empleado', 'servicio', 'solicitudesEspecialidades' => function ($query) {
            $query->where('IdEstado', 1)->with('especialidad');
        }, 'recetas' => function ($query) {
            $query->with('puntoCarga', 'detalles');
        }])
            ->whereDate('FechaIngreso', '>=', $date_ini)
            ->whereDate('FechaIngreso', '<=', $date_end)
            ->where('IdTipoServicio', 1)
            ->where(function ($query) {
                $query->whereHas('solicitudesEspecialidades', function ($query) {
                    $query->where('IdEstado', 1);
                })->orWhereHas('recetas');
            })
            ->OrderByDesc('IdAtencion');
        isset($request->user_medico_id) && $query->whereHas('medico', function ($query) use ($request) {
            $query->where('IdEmpleado', $request->user_medico_id);
        });

        isset($request->nro_cuenta) && $query->where('IdCuentaAtencion', $request->nro_cuenta);

        return $query;
    }
}
