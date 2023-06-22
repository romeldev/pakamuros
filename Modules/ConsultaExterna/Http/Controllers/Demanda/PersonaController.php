<?php
namespace Modules\ConsultaExterna\Http\Controllers;

use App\Classes\RENIEC;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;

use Modules\ConsultaExterna\Http\Requests\PersonaRequest;
use Modules\ConsultaExterna\Models\Demanda\Persona;


class PersonaController extends Controller{
    

    public function index(Request $request){

        return 0;
    }
    public function store(PersonaRequest $request){

        return 0;
    }

    public function buscarReniecLocal(Request $request)
    {
        $request->validate([
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required',
        ]);

        $persona = Persona::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])->first();

        if($persona) {
            $data = [ 'status' => true, 'source' => 'LOCAL', 'data' => $persona->toArray() ];
        }else {
            $persona = (array) RENIEC::searchDNI($request->NroDocumento);

            if(count($persona)) {
                $data = ['status' => true, 'source' => 'RENIEC', 'data' => $persona ];
            }else {
                $data = [ 'status' => true, 'source' => null, 'data' => null ];
            }
        }

        return response()->json($data);
    }
}

?>