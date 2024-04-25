<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
use Modules\Common\Models\Establecimiento;

class TestController extends Controller
{
    public function index(Request $request)
    {

        

        $descrip = "PERFIL PREOPERATORIO (HEMOGRAMA 3RA. GENERACIÓN, GRUPOS SANGUÍNEO, FACTOR RH, TIEMPO DE COAGULACIÓN Y SANGRÍA, TIEMPO DE PROTROMBINA, GLUCOSA, HIV, VDRL, EXAMEN COMPLETO DE ORINA)";


        if(strlen($descrip)>100){
            // $descrip = substr($descrip, 0, 100).'...';
            $descrip = mb_substr($descrip, 0, 100, 'UTF-8').'...';
            // $descrip = "hola";
        }



        echo $descrip;

        return;




        $data = Excel::toCollection(new ReadImport(), base_path('database/seeds/data/MAESTRO_EESS_TMP.xlsx'))[0];

        $codigos = $data->map(function($item){
            return fill($item['codigo_unico'], '0', 5);
        })->values()->toArray();
        

        $estabs = Establecimiento::whereIn('Codigo', $codigos)->get();


        dd($estabs->count(), count($codigos));


        
    }
}