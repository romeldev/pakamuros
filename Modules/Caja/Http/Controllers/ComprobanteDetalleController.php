<?php

namespace Modules\Caja\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Models\ComprobantePagoDetalle;

class GestionController extends Controller
{
    public function filter(){
        $meta = [];
        response()->json($meta);
    }

    public function records(){

    }

    public function getData($request){
        $query = ComprobantePagoDetalle::query();

        return $query;
    }
}
