<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;
use Composer\DependencyResolver\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AreaLaboratorioController extends Controller
{
    public function listar()
    {
        $resultado =  Cache::remember('OL.AreaLaboratorio.Listar', 360, function () {
            return DB::connection('sqlsrv')->table("AreasLaboratorio")
                ->get();
        });
        if (!$resultado->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros', 'resultado' => $resultado];
    }
}
