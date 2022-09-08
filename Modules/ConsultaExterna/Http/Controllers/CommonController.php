<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ConsultaExterna\Models\Odonto\Odontograma;
use Modules\ConsultaExterna\Models\Odonto\TipoTratamiento;

class CommonController extends Controller
{
    public function indexdemo()
    {
        $records = TipoTratamiento::where('parent_id', null)->with('childs')->get();
        dd($records->toArray());
    }

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaCRUDOdonto($request)
    {
        $data = [];
        $odonto = Odontograma::with(['dientes' => function ($query) {
            $query->with(['tipoRaiz', 'tipoOclusal']);
        }])->first();
        $data['odontograma'] = $odonto->dientes->groupBy('cuadrante');


        return $data;
    }
}
