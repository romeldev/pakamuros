<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Modules\CentroQuirurgico\Models\SolicitudSalaOperacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Resources\SolicitudSalaOperacionResource;

class SolicitudSalaOperacionController extends Controller
{

    public function filter(){
        $data = [];
        response()->json($data);
    }

    public function records(Request $request)
    {
        $records = $this->getData($request);
        return SolicitudSalaOperacionResource::collection($records->paginate());
    }

    private function getData($request){
        $query = SolicitudSalaOperacion::query();
        return $query;
    }

}
