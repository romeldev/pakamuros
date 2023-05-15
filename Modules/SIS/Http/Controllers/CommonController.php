<?php

namespace Modules\SIS\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\ServicioCodPrestacional;
use App\SIGH\Models\Maestra\CondicionOcupacion;
use App\SIGH\Models\Maestra\EstadoCama;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\TipoCama;
use App\SIGH\Models\Maestra\UpsRenaes;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMetaFuaAtencionForm($request)
    {
        $data['personalAtencionOptions'] = [
            [ "value" => 1, "text" => "De la IPRESS" ],
            [ "value" => 2, "text" => "Itinerante" ],
            [ "value" => 3, "text" => "Oferta Flex." ],
        ];

        $data['lugarAtencionOptions'] = [
            [ "value" => 1, "text" => "Intramural" ],
            [ "value" => 2, "text" => "Extramural" ],
        ];

        $data['atencionOptions'] = [
            [ "value" => 1, "text" => "Ambulatoria" ],
            [ "value" => 2, "text" => "Referencia" ],
            [ "value" => 3, "text" => "Emergencia" ],
        ];

        $data['saludMaternaOptions'] = [
            [ "value" => 0, "text" => "NINGUNO" ],
            [ "value" => 1, "text" => "Gestante" ],
            [ "value" => 2, "text" => "Puerpera" ],
        ];

        $data['etnias'] = Etnia::displaySelect();
        $data['ups'] = UpsRenaes::all();
        $data['conceptosPrestacionales'] = ServicioCodPrestacional::all();


        return response()->json($data);
    }

}
