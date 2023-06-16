<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Models\SOPProgramacion;

class SOPProgramacionCabController extends Controller
{
    public function index(Request $request){
        $query = $this->getData($request);
    }

    private function getData($request){
        $query = SOPProgramacion::query();

        return $query;
    }
}
