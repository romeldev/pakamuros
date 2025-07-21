<?php

namespace Modules\Obstetricia\Http\Controllers;

use App\Models\TipoSexo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Servicio;
use Modules\Enfermeria\Models\Turno;
use Modules\Obstetricia\Models\Olor;
use App\SIGH\Models\Maestra\TipoCama;
use App\SIGH\Models\Maestra\EstadoCama;
use Modules\Enfermeria\Models\NicCampo;
use Modules\Enfermeria\Models\NicClase;
use Modules\Enfermeria\Models\NocClase;
use Modules\Obstetricia\Models\Liquido;
use Modules\Enfermeria\Models\SubEscala;
use App\Models\TipoCondicionRecienNacido;
use App\SIGH\Models\Maestra\DocIdentidad;
use Modules\Enfermeria\Models\EscalaCrud;
use Modules\Enfermeria\Models\NandaClase;
use Modules\Enfermeria\Models\NocDominio;
use Modules\Enfermeria\Models\ValorCampo;
use Modules\Enfermeria\Models\NandaDominio;
use Modules\Enfermeria\Models\NocResultado;
use Modules\Obstetricia\Models\Extremidades;
use App\SIGH\Models\Maestra\GradoInstruccion;
use Modules\Enfermeria\Models\CampoSubEscala;
use Modules\Enfermeria\Models\NicIntervencion;
use App\SIGH\Models\Maestra\CondicionOcupacion;
use Modules\Enfermeria\Models\NandaDiagnostico;
use Modules\Obstetricia\Models\GradoEncajamiento;
use Modules\Obstetricia\Models\ObsCondicionMaterna;
use Modules\Obstetricia\Models\BalanceHidricoParametro;
use Modules\Obstetricia\Models\ObsConsistencia;
use Modules\Obstetricia\Models\ObsMembranasOvulares;
use Modules\Obstetricia\Models\ObsOrificios;
use Modules\Obstetricia\Models\ObsPosicion;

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

    public function getMetaPanelCamas($request)
    {
        $data['CondicionesOcupacion'] = CondicionOcupacion::all();
        $data['TiposCama'] = TipoCama::all();
        $data['EstadosCama'] = EstadoCama::all();
        $data['ServiciosConCamas'] = Servicio::whereHas('camas')->get();

        return response()->json($data);
    }


    public function getMetaEvolucionForm($request)
    {
        $data['NandaDominios'] = NandaDominio::all();
        $data['NandaClases'] = NandaClase::all();
        $data['NandaDiagnosticos'] = NandaDiagnostico::all();

        $data['NocDominios'] = NocDominio::all();
        $data['NocClases'] = NocClase::all();
        $data['NocResultados'] = NocResultado::all();

        $data['NicCampos'] = NicCampo::all();
        $data['NicClases'] = NicClase::all();
        $data['NicIntervenciones'] = NicIntervencion::all();

        return response()->json($data);


        $data['NandaDominios'] = NandaDominio::all()->map(function ($item) {
            return [
                $item->IdDominio,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NandaClases'] = NandaClase::all()->map(function ($item) {
            return [
                $item->IdClase,
                $item->IdDominio,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NandaDiagnosticos'] = NandaDiagnostico::all()->map(function ($item) {
            return [
                $item->IdDiagnostico,
                $item->IdClase,
                $item->Codigo,
                $item->Nombre,
            ];
        });

        $data['NocDominios'] = NocDominio::all()->map(function ($item) {
            return [
                $item->IdDominio,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NocClases'] = NocClase::all()->map(function ($item) {
            return [
                $item->IdClase,
                $item->IdDominio,
                $item->Codigo,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NocResultados'] = NocResultado::all()->map(function ($item) {
            return [
                $item->IdResultado,
                $item->IdClase,
                $item->Codigo,
                $item->Nombre,
            ];
        });

        $data['NicCampos'] = NicCampo::all()->map(function ($item) {
            return [
                $item->IdCampo,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NicClases'] = NicClase::all()->map(function ($item) {
            return [
                $item->IdClase,
                $item->IdCampo,
                $item->Codigo,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NicIntervenciones'] = NicIntervencion::all()->map(function ($item) {
            return [
                $item->IdIntervencion,
                $item->IdClase,
                $item->Codigo,
                $item->Nombre,
            ];
        });

        return response()->json($data);
    }

    public function getMetaBalanceHidrico()
    {/*
        $data['ParametrosIngreso'] = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::INGRESO)
                                                                    ->orderBy('Orden')
                                                                    ->get();
        $data['ParametrosEgreso'] = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)
                                                                    ->orderBy('Orden')
                                                                    ->get();*/
        $data['Turnos'] = Turno::all();
        return response()->json($data);
    }


    public function getMetaEgreso24Form()
    {
        $parametros = [];
        $bhParametros = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)->get();
        $addParam = function ($codigo, $editable = null) use ($bhParametros, &$parametros) {
            $item = $bhParametros->where('Codigo', $codigo)->first();
            $parametros[] = [
                'Codigo' => $item->Codigo,
                'Descripcion' => $item->Nombre,
                'Editable' => $editable === null ? $item->Editable : $editable,
            ];
        };

        $addParam('DIUR');
        $addParam('DEP');
        $addParam('VOM');
        $addParam('ASP');
        $addParam('DRE01', false);
        $addParam('OE01');
        $addParam('OE02');

        $data['Parametros'] = $parametros;
        return response()->json($data);
    }

    private function getMetaEnfermeroForm(Request $request)
    {
        $idTipoEmpleado = 28;
        // Consulta para obtener los empleados con IdTipoEmpleado = 19 y la descripción de tipoEmpleado
        $enfermeros = Empleado::where('Empleados.IdTipoEmpleado', $idTipoEmpleado)
            ->join('TiposEmpleado', 'Empleados.IdTipoEmpleado', '=', 'TiposEmpleado.IdTipoEmpleado')
            ->orderBy('Empleados.ApellidoPaterno', 'desc')
            ->select(
                'Empleados.IdEmpleado as value',
                DB::raw("CONCAT(Empleados.ApellidoPaterno, ' ', Empleados.ApellidoMaterno, ' ', Empleados.Nombres) as text")
            )
            ->get();

        return response()->json(['enfermeros' => $enfermeros]);
    }

    public function getMetaRecienNacidosForm()
    {
        $data['TipoCondicionRN'] = TipoCondicionRecienNacido::DisplaySelect();
        $data['TiposSexo'] = TipoSexo::DisplaySelect();
        $data['TiposDocIdentidad'] = DocIdentidad::whereIn('IdDocIdentidad', [5, 7])->DisplaySelect();
        return response()->json($data);
    }
    public function getMetaEscalas()
    {
        $data['escalasList'] = EscalaCrud::DisplaySelect();
        return response()->json($data);
    }
    public function getMetaSubEscalas()
    {
        $data['subescalasList'] = SubEscala::DisplaySelect();
        return response()->json($data);
    }
    public function getMetaCampos()
    {
        $data['subescalaList'] = SubEscala::DisplaySelect();
        $subescalaSeleccionado = $this->form->Idsubescala ?? null;  // Asumimos que el tipo de área viene de la solicitud
        $data['camposList'] = CampoSubEscala::displaySelect($subescalaSeleccionado);

        return response()->json($data);
    }
    public function getMetaValoresCampo()
    {
        $data['valoresCampoList'] = ValorCampo::DisplaySelect();
        return response()->json($data);
    }

    public function getMetaSubEscalasForm(Request $request)
    {
        $escalaId = $request->input('escalaId'); // Obtener el ID de la escala desde la solicitud
        $data['subescalasList'] = SubEscala::where('IdEscala', $escalaId)->get(); // Filtrar por IdEscala
        return response()->json($data);
    }
    public function getMetaCamposForm(Request $request)
    {
        $subescalaId = $request->input('subescalaId'); // Obtener el ID de la subescala desde la solicitud
        $data['camposList'] = CampoSubEscala::where('IdSubescala', $subescalaId)->get(); // Filtrar por IdSubescala
        return response()->json($data);
    }
    public function getMetaValoresCampoForm(Request $request)
    {
        $campoId = $request->input('campoId'); // Obtener el ID del campo desde la solicitud
        $data['valoresCampoList'] = ValorCampo::where('IdCampo', $campoId)->get(); // Filtrar por IdCampo
        return response()->json($data);
    }
    // private function getMetaGradoEncajamientoForm(Request $request)
    // {
    //     $meta['gradosEncajamiento'] = GradoEncajamiento::displaySelect();
    //     return response()->json($meta);
    // }
    // private function getMetaLiquidoForm(Request $request)
    // {
    //     $meta['liquido'] = Liquido::displaySelect();
    //     return response()->json($meta);
    // }
    // private function getMetaOlorForm(Request $request)
    // {
    //     $meta['olor'] = Olor::displaySelect();
    //     return response()->json($meta);
    // }
    // private function getMetaExtremidadesForm(Request $request)
    // {
    //     $meta['extremidades'] = Extremidades::displaySelect();
    //     return response()->json($meta);
    // }
    public function getMetaCondicionMaternaForm($request)
    {
        $data['condicionMaterna'] = ObsCondicionMaterna::displaySelect();

        return response()->json($data);
    }
    public function getMetaObstetricosForm($request)
    {
        $data['posiciones'] = ObsPosicion::displaySelect();
        $data['orificios'] = ObsOrificios::displaySelect();
        $data['consistencias'] = ObsConsistencia::displaySelect();
        $data['membranas'] = ObsMembranasOvulares::displaySelect();
        
        $data['extremidades'] = Extremidades::displaySelect();
        $data['olor'] = Olor::displaySelect();
        $data['liquido'] = Liquido::displaySelect();
        $data['gradosEncajamiento'] = GradoEncajamiento::displaySelect();
        return response()->json($data);
    }
}
