<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;

use App\Models\FuenteFinanciamiento;

class FuenteFinanciamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listarSelect()
    {
        $fuentesFinanciamiento = FuenteFinanciamiento::select('IdFuenteFinanciamiento', 'Descripcion')
        ->get();

        if (!$fuentesFinanciamiento->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'fuentesFinanciamiento' => $fuentesFinanciamiento];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'fuentesFinanciamiento' => $fuentesFinanciamiento];
        }
    }
}
