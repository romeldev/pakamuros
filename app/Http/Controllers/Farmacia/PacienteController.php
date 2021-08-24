<?php

namespace App\Http\Controllers\Farmacia;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    public static function descripcionCorta($idPaciente)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_DESCRIPCION_PACIENTE ?", [$idPaciente])[0];
    }
}
