<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Models\TipoSexo;
use Illuminate\Support\Facades\Cache;

class TipoSexoController extends Controller
{
    public function listarSelect()
    {
        $tipossexo =  Cache::rememberForever('OL.TipoSexo.ListarSelect', function () {
            return TipoSexo::get();
        });

        if (!$tipossexo->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'tipossexo' => $tipossexo];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros', 'tipossexo' => $tipossexo];
    }
}
