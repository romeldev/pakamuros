<?php

namespace Modules\SISPRO\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\UpsRenaes;
use Illuminate\Http\Request;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;
use Modules\SISPRO\Models\Maestra\DestinoAsegurado;
use Modules\SISPRO\Models\Maestra\Especialidad;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\Etnia;
use Modules\SISPRO\Models\Maestra\GradoIE;
use Modules\SISPRO\Models\Maestra\LugarAtencion;
use Modules\SISPRO\Models\Maestra\ModalidadAtencion;
use Modules\SISPRO\Models\Maestra\NivelIE;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Modules\SISPRO\Models\Maestra\PasoSemaforo;
use Modules\SISPRO\Models\Maestra\Servicio;
use Modules\SISPRO\Models\Maestra\Sexo;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Modules\SISPRO\Models\Maestra\TipoPersonal;
use Modules\SISPRO\Models\Maestra\TurnoIE;
use Modules\SISPRO\Models\Periodo;
use Modules\SISPRO\Models\Rc\Rc77;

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
        $data['personalAtencionOptions'] = OrigenPersonal::displaySelect();

        $data['lugaresAtencion'] = LugarAtencion::displaySelect();

        $data['tiposAtencion'] = TipoAtencion::where('IdTipoAtencion', '<>', TipoAtencion::SIN_TIPO)->displaySelect();

        $data['tiposDocumentos'] = TipoDocumento::whereIn('IdTipoDocumento', [1, 3, 4, 2])->displaySelect();

        $data['sexos'] = Sexo::displaySelect();

        $data['condicionesMaterna'] = CondicionMaterna::displaySelect();

        $data['etnias'] = Etnia::displaySelect();

        $data['ups'] = UpsRenaes::displaySelect(); // ORIGINAL

        $data['modalidadesAtencion'] = ModalidadAtencion::whereIn('IdModalidadAtencion', [1, 3])->displaySelect();

        $data['destinosAsegurado'] = DestinoAsegurado::displaySelect();

        $data['IENiveles'] = NivelIE::displaySelect();
        $data['IEGrados'] = GradoIE::displaySelect();
        $data['IETurnos'] = TurnoIE::displaySelect();
        $data['mServicios'] = Servicio::displaySelect();

        $data['tiposPersonal'] = TipoPersonal::displaySelect();
        $data['especialidades'] = Especialidad::orderBy('Descripcion')->displaySelect();

        $data['estadosFua'] = EstadoFua::displaySelect();

        return response()->json($data);
    }

    public function getMetaConsultaPaquete($request)
    {
        $data['pasosSemaforo'] = PasoSemaforo::all();
        return response()->json($data);
    }

    public function getMetaPaqueteForm($request)
    {
        $data['periodos'] = Periodo::orderBy('Anio', 'desc')->orderBy('Mes', 'desc')->get()->transform(function($item) {
            return [
                'IdPeriodo' => $item->IdPeriodo,
                'Anio' => $item->Anio,
                'Mes' => $item->Mes,
                'DescripcionMes' => $item->DescripcionMes,
                'FechaApertura' => $item->FechaApertura,
                'FechaCierre' => $item->FechaCierre,
            ];
        });
        return response()->json($data);
    }

    public function getCodigosPrestacionalesPorAtencion($request)
    {
        $data = [];

        if(isset($request->IdAtenciones[0])) {
            $atenciones = Atencion::whereIn('IdAtencion', $request->IdAtenciones)
                ->with(['ServicioIngreso.CodigosPrestacionales'])
                ->get()
                ;

            $codigos = [];
            foreach($atenciones as $atencion) {
                $codigos = array_merge($codigos, $atencion->ServicioIngreso->CodigosPrestacionales->pluck('FuaCodigoPrestacion')->toArray());
            }

            $data['codigosPrestacionales'] = Servicio::whereIn('IdServicio', $codigos)->get()->transform(function($item) {
                return [
                    'value' => $item->IdServicio,
                    'text' => $item->Descripcion,
                ];
            });
            $data['codigosPrestacionalesPreventivos'] = Rc77::whereIn('Codigo',$codigos)->displaySelect();

            /*$data['codigosPrestacionalesPreventivos'] = Servicio::whereIn('IdServicio', $codigosPreventivos)->get()->transform(function($item) {
                return [
                    'value' => $item->IdServicio,
                    'text' => $item->IdServicio.' - '.$item->Descripcion,
                ];
            });*/
        }

        return response()->json($data);
    }

    public function getMetaFuaList(){
        $data['mServicios'] = Servicio::displaySelect();
        $data['fuaEstados'] = EstadoFua::displaySelect();
        return response()->json($data);
    }

}
