<?php

namespace Modules\Reporte\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Reporte\Models\RecetaFarmacia;

class RecetaFarmaciaController extends Controller
{
    public function __invoke($id)
    {
        $recetaFarmacia = new RecetaFarmacia();
        // $recetaFarmacia->setResource($id);
        return $recetaFarmacia->inline();
    }
}
