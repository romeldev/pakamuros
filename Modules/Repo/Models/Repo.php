<?php

namespace Modules\Repo\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;
use Modules\Repo\Http\Resources\RepoEspecialidadResource;
use Modules\Repo\Http\Resources\RepoMedicoResource;
use Modules\Repo\Http\Resources\RepoServicioResource;

class Repo extends ModelBase {

    public static function maestras()
    {
        $medicos = Medico::query()
        ->with([
            'Empleado',
            'Especialidades.Servicios',
            'Servicios'
        ])
        ->get();

        $servicios = Servicio::get();
        $especialidades = Especialidad::get();

        $data['medicos'] = RepoMedicoResource::collection($medicos);
        $data['servicios'] = RepoServicioResource::collection($servicios);
        $data['especialidades'] = RepoEspecialidadResource::collection($especialidades);

        return $data;
    }
}
