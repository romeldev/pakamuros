<?php

namespace Modules\His\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Programacion\Models\Medico;

class BuscarController extends Controller
{
    
    public function buscarMedico(Request $request)
    {   
       $data = $request->data;
       if ($data) {
            return Medico::when($request->data, function($q,$value){
                        $q->whereHas('empleado', function($q) use($value){
                        $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
                        });
                    })
                    ->DisplaySelectHis();
       } else return [];
        
    }

    
}
