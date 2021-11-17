<?php

namespace Modules\Almacen\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Almacen\Models\CentroCosto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\SIGA\DetallePecosa;

class PecosaController extends Controller
{
    public function search(Request $request)
    {
        $pecosa = $request->pecosa;
        $ano_ejec= $request->ano_ejec;
        DetallePecosa::where('NRO_PECOSA',$pecosa)->get();
    }
}
