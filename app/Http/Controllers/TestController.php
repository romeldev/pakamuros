<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\ServicioV;

class TestController extends Controller
{
    public function index(Request $request)
    {

        $servicios = ServicioV::with([
            'Consultorios',
            'TipoServicio',
            'DepartamentoHospital',
            'ServicioCatalogo',
            'Ups',
        ])->get();
        dd($servicios->toArray());
    }
}
