<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ConsultaExterna\Models\Odonto\Condicion;
use Modules\ConsultaExterna\Models\Odonto\EtapaVida;
use Modules\ConsultaExterna\Models\Odonto\Odontograma;
use Modules\ConsultaExterna\Models\Odonto\TipoSeccionDental;

class CommonController extends Controller
{
    public function indexdemo()
    {
        $records = Condicion::where('parent_id', null)->with('childs')->get();
        //dd($records->toArray());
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
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['etapas_vida'] = EtapaVida::DisplaySelect();
        $data['especialistas'] = User::DisplaySelect();

        return $data;
    }

    private function getOdontograma($request)
    {
        $data = [];
        $odonto = Odontograma::first();
        $data['odontograma'] =  $odonto->default_dientes;
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['secciones'] = TipoSeccionDental::get();

        return $data;
    }

    private function getMetaDiente($request)
    {
        $data = [];
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['secciones'] = TipoSeccionDental::get();

        return $data;
    }
}
