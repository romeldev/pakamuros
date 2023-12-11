<?php
namespace App\Http\Controllers;

use App\Services\Reniec;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\User;
use Modules\Common\Models\Consultorio;
use Modules\Common\Models\Identidad;
use Modules\Common\Models\Servicio2;

class TestController extends Controller
{
    public function index(Request $request){


        $servicios = Servicio2::with('Consultorios')->get();

        dd($servicios->toArray());

        $consultorios = Consultorio::all();

        $servicios = Servicio::all();

        dd($consultorios->toArray());
    }

    public function searchReniec()
    {
        $res = Reniec::search('72918104');

        dd($res);
    }
    
}
