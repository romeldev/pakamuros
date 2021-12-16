<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Facturacion\Paciente;
use Illuminate\Http\Request;
use Modules\Soporte\Models\MotivoSolicitud;
use Modules\Soporte\Models\Solicitud;
use Modules\Soporte\Models\TipoJustificacion;

class SolicitudController extends Controller
{
    public function filter()
    {
        $motivos = MotivoSolicitud::DisplaySelect();
        $tipos_justificaciones = TipoJustificacion::DisplaySelect();

        return compact('motivos','tipos_justificaciones');
    }

    public function form()
    {
        $motivos = MotivoSolicitud::DisplaySelect();
        $tipos_justificaciones = TipoJustificacion::DisplaySelect();
        $pacitnes = Paciente::get();

        return compact('motivos','tipos_justificaciones');
    }

    public function records(Request $request)
    {
        $per_page = $request->per_page ?? config("soporte.pagination.per_page");
        $records = $this->getRecords($request);
        return $records->paginate($per_page);
    }

    public function getRecords($param)
    {
        $sol = Solicitud::query();

        return $sol;
    }
}
