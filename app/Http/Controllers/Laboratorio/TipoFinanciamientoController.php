<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Models\TipoFinanciamiento;
use Illuminate\Support\Facades\Cache;

class TipoFinanciamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarSelect()
    {
        $tiposfinanciamiento = Cache::remember('OL.TipoFinanciamiento.ListarSelect', 720, function () {
            return TipoFinanciamiento::select('IdTipoFinanciamiento','Descripcion')->
            whereRaw("IdTipoFinanciamiento IN (1,2,3)")
            ->get();
        });

        if (!$tiposfinanciamiento->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'tiposfinanciamiento' => $tiposfinanciamiento];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'tiposfinanciamiento' => $tiposfinanciamiento];
        }
    }
}
