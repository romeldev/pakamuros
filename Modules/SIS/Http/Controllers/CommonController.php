<?php

namespace Modules\SIS\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\Sexo;
use App\SIGH\Models\Maestra\UpsRenaes;
use Illuminate\Http\Request;
use Modules\SIS\Models\CondicionMaterna;
use Modules\SIS\Models\DestinoAsegurado;
use Modules\SIS\Models\DestinoAtencion;
use Modules\SIS\Models\FuaAtencion;
use Modules\SIS\Models\IEGrado;
use Modules\SIS\Models\IENivel;
use Modules\SIS\Models\IETurno;
use Modules\SIS\Models\LugarAtencion;
use Modules\SIS\Models\ModalidadAtencion;
use Modules\SIS\Models\MServicio;
use Modules\SIS\Models\TipoAtencion;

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
        $data['personalAtencionOptions'] = FuaAtencion::personalAtiendeOptions();

        $data['lugaresAtencion'] = LugarAtencion::displaySelect();
        $data['tiposAtencion'] = TipoAtencion::displaySelect();
        $data['tiposDocumentos'] = DocIdentidad::whereIn('IdDocIdentidad', [0, 1, 2, 7])->displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['etnias'] = Etnia::displaySelect();


        $data['condicionesMaterna'] = CondicionMaterna::where('cdm_IdEstado', 0)->displaySelect();

        $data['etnias'] = Etnia::displaySelect();
        $data['ups'] = UpsRenaes::displaySelect();
        // $data['conceptosPrestacionales'] = ServicioCodPrestacional::all();
        $data['modalidadesAtencion'] = ModalidadAtencion::where('mod_IdEstado', 0)->whereIn('mod_IdModalidad', [1, 3])->displaySelect();

        $data['destinosAsegurado'] = DestinoAsegurado::displaySelect();

        $data['IENiveles'] = IENivel::displaySelect();
        $data['IEGrados'] = IEGrado::displaySelect();
        $data['IETurnos'] = IETurno::displaySelect();

        $data['mServicios'] = MServicio::displaySelect();

        return response()->json($data);
    }

}
