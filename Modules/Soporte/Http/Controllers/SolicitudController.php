<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Soporte\Models\MotivoSolicitud;
use Modules\Soporte\Models\Solicitud;
use Modules\Soporte\Models\TipoJustificacion;

class SolicitudController extends Controller
{
    public function filter()
    {
        $motivos = MotivoSolicitud::OrderByName()->DisplaySelect();
        $tipos_justificaciones = TipoJustificacion::OrderByName()->DisplaySelect();

        return compact('motivos','tipos_justificaciones');
    }

    public function form()
    {
        $motivos = MotivoSolicitud::OrderByName()->DisplaySelect();
        $tipos_justificaciones = TipoJustificacion::OrderByName()->DisplaySelect();
        $servicios = TipoServicio::OrderByDescripcion()->DisplaySelect();

        return compact('motivos','tipos_justificaciones','servicios');
    }

    public function searchPaciente(Request $request)
    {
        $paciente = Paciente::select("Pacientes.*", DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
        + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS ApellidosNombres"))->firstWhere('NroHistoriaClinica',$request->hc);
        $paciente = $paciente ?? (object)[];

        return compact('paciente');
    }

    public function records(Request $request)
    {
        $per_page = $request->per_page ?? config("soporte.pagination.per_page");
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }

    public function store(Request $request)
    {
        dd($request->all());
    }

    public function getRecords($param)
    {
        $sol = Solicitud::query();

        return $sol;
    }
}
