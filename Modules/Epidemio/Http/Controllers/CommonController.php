<?php

namespace Modules\Epidemio\Http\Controllers;

use App\Models\Admision\TipoDocIdentidad;
use App\SIGH\Models\Maestra\Departamento;
use App\SIGH\Models\Maestra\GradoInstruccion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Epidemio\Models\Diabetes\EstadoCaso;
use Modules\Epidemio\Models\Diabetes\IndicadorCumplimiento;
use Modules\Epidemio\Models\Diabetes\TipoCaso;
use Modules\Epidemio\Models\Diabetes\TipoDiabetes;
use Modules\Epidemio\Models\Diabetes\TipoSeguro;
use App\SIGH\Models\Maestra\Pais;
use Modules\Common\Models\HisColegio;
use Modules\Common\Models\Parametro;
use Modules\Maestro\Models\TipoSexo;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    public function diabetesMeta(){
        $meta['EESS'] = Parametro::findKey('DATOS_GENERALES.CODIGO');
        $meta['Sexos'] = TipoSexo::DisplaySelect();
        $meta['Paises'] = Pais::DisplaySelect();
        $meta['Departamentos'] = Departamento::DisplaySelect();
        $meta['EstadosCasos'] = EstadoCaso::DisplaySelect();
        $meta['IndicadoresCumplimientos'] = IndicadorCumplimiento::DisplaySelect();
        $meta['TiposCasos'] = TipoCaso::DisplaySelect();
        $meta['TiposDiabetes'] = TipoDiabetes::DisplaySelect();
        $meta['TiposSeguros'] = TipoSeguro::DisplaySelect();
        $meta['DocumentosIdent'] = TipoDocIdentidad::DisplaySelect();
        $meta['GradosInstruccion'] = GradoInstruccion::DisplaySelect();
        $meta['HisColegios'] = HisColegio::DisplaySelect();

        return response()->json($meta);
    }

    public function provincias(Request $request)
    {
        $pais = $request->IdPais;
        $departamentos = Pais::find($pais)->departamentos()->get();
        return response()->json($departamentos);
    }


}
