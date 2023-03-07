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
        $data['especialistas'] = User::DisplaySelect();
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
        $query = Atencion::with(['paciente', 'medico.empleado', 'servicio', 'solicitudesEspecialidades.especialidad', 'recetas' => function ($query) {
            $query->with('puntoCarga' , 'detalles');
        }])
            ->whereDate('FechaIngreso', '>=', $date_ini)
            ->whereDate('FechaIngreso', '<=', $date_end)
            ->where('IdTipoServicio', 1)->whereHas('solicitudesEspecialidades')
            ->whereHas('recetas', function ($query) {
                $query->where('IdPuntoCarga', '!=', 5);
            })
            ->OrderByDesc('IdAtencion');

        return $query;
    }
}
