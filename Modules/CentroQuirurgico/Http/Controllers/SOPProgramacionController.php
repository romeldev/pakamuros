<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Resources\SOPProgramacionResource;
use Modules\CentroQuirurgico\Models\SOPProgramacion;

class SOPProgramacionController extends Controller
{
    public function index(Request $request){
        $query = $this->getData($request);
        $records = SOPProgramacionResource::collection($query->get());
        return response()->json($records);
    }

    public function store(Request $request){
        $userId = auth()->user()->IdEmpleado;
        $record = SOPProgramacion::create($request->all());
        return response()->json('OK');
    }

    private function getData($request){
        $query = SOPProgramacion::query();
        isset($request->cab_id) && $query->where('cab_id', $request->cab_id);
        return $query;
    }
}
