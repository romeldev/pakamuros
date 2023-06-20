<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Resources\SOPProgramacionCabListResource;
use Modules\CentroQuirurgico\Models\SOPProgramacionCab;

class SOPProgramacionCabController extends Controller
{
    public function index(Request $request){
        $query = $this->getData($request);
        $data = SOPProgramacionCabListResource::collection($query->get());
        return response()->json($data);
    }

    public function store(Request $request){
        $data = $request->all();
        dd($data);
    }

    private function getData($request){
        $query = SOPProgramacionCab::query();

        return $query;
    }
}
