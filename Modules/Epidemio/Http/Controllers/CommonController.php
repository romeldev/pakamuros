<?php

namespace Modules\Epidemio\Http\Controllers;

use App\Models\Admision\TipoDocIdentidad;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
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
use Modules\Common\Models\Empleado;
use Modules\Common\Models\HisColegio;
use Modules\Common\Models\Parametro;
use Modules\Epidemio\Models\Diabetes\ConfigComorbilidad;
use Modules\Epidemio\Models\Diabetes\ConfigComplicacion;
use Modules\Epidemio\Models\Diabetes\ConfigLab;
use Modules\Epidemio\Models\Diabetes\ConfigTratamiento;
use Modules\Epidemio\Models\EpiCuentaAtencion;
use Modules\Laboratorio\Models\v1\Examen;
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


    public function diabetesMeta()
    {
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
    private function getMedicoRegistraForm(Request $request)
    {
        // Obtener y formatear los tipos de comprobante, ordenados por descripción
        $data['medicoregistra'] = Empleado::whereHas('medico', function ($query) {
            // Aquí definimos el filtro para asegurarnos de que solo los empleados con médicos asociados sean seleccionados
            $query->whereNotNull('IdMedico');
        })->orderBy('ApellidoPaterno', 'asc')
        ->displaySelect();
        // $data['pacienteDiabetes'] = Paciente::orderBy('ApellidoPaterno', 'asc')->displaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }
    public function diabetesCaptacionByCuenta(Request $request)
    {
        $cuenta = EpiCuentaAtencion::find($request->IdCuenta);
        $data = [
            'Peso' => $cuenta->Atencion->AtencionCe->TriajePeso,
            'Talla' => $cuenta->Atencion->AtencionCe->TriajeTalla,
            'Presion' => $cuenta->Atencion->AtencionCe->TriajePresion,
            'PerimetroCintura' => $cuenta->Atencion->AtencionCe->TriajePab,
            'IdTipoEdad' => $cuenta->Atencion->IdTipoEdad,
            'Edad' => $cuenta->Atencion->Edad,
            'IdTipoSexo' => $cuenta->EpiPaciente->IdTipoSexo,
            'TiempoEnfAnios' => $cuenta->EpiPaciente->TiempoEnfermedad[0] ?? 0,
            'TiempoEnfMeses' => $cuenta->EpiPaciente->TiempoEnfermedad[1] ?? 0,
            'NroConsultas' => $cuenta->EpiPaciente->cePorDiabetes12Meses->count(),
            'NroHosp' => $cuenta->EpiPaciente->hospPorDiabetes12Meses->count(),
        ];
        return response()->json($data);
    }

    public function diabetesLaboratorioByCuenta(Request $request)
    {
        $cuenta = EpiCuentaAtencion::find($request->IdCuenta);
        $values = [];
        $configsLab = ConfigLab::all();
        $codigos = $configsLab->pluck('Codigo');
        $closure = function ($query) use ($codigos) {
            $query->whereIn('codigo', $codigos->toArray());
        };
        $examenes = Examen::query()
            ->whereHas('Orden', function ($query) use ($cuenta) {
                $query->where('IdPaciente', $cuenta->IdPaciente);
            })
            ->whereHas('Plantilla', $closure)
            ->with(['Pruebas', 'Plantilla'])
            ->orderBy('FechaCreacion', 'desc')
            ->get();

        foreach ($examenes as $examen) {
            $config = $configsLab->where('Codigo', $examen->Plantilla->codigo)->first();
            if (!$config)  continue;
            foreach ($examen->Pruebas as $prueba) {
                $values[$config->Parametro] = $prueba->Resultado;
                continue;
            }
        }
        return response()->json($values);
    }

    public function diabetesComorbilidadByCuenta(Request $request)
    {
        $cuenta = EpiCuentaAtencion::find($request->IdCuenta);
        $values = array();
        $configs = ConfigComorbilidad::all();
        $codigos = $configs->pluck('Codigo')->toArray();
        $codigos = array_reduce($codigos, 'array_merge', array());
        // dd($cuenta->IdPaciente, $codigos);
        $diagnosticos = AtencionDiagnostico::query()
            ->with(['diagnostico'])
            ->whereHas('atencion', function ($query) use ($cuenta) {
                $query->where('IdPaciente', $cuenta->IdPaciente);
            })
            ->whereHas('diagnostico', function ($query) use ($codigos) {
                $query->whereIn('CodigoCIE10', $codigos);
            })
            ->whereHas('subClasificacionDx', function ($query) {
                $query->where('Codigo', '!=', 'P');
            })
            ->get();
        foreach ($configs as $config) {
            $values[$config->Parametro] = null;
            $temps = $diagnosticos->filter(function ($item) use ($config) {
                return  in_array(trim($item->diagnostico->CodigoCIE10), $config->Codigo);
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = 1;
        }
        return response()->json($values);
    }

    public function diabetesComplicacionByCuenta(Request $request)
    {
        $cuenta = EpiCuentaAtencion::find($request->IdCuenta);
        $values = array();
        $configs = ConfigComplicacion::all();
        $codigos = $configs->pluck('Codigo')->toArray();
        $codigos = array_reduce($codigos, 'array_merge', array());
        $diagnosticos = AtencionDiagnostico::query()
            ->with(['diagnostico'])
            ->whereHas('atencion', function ($query) use ($cuenta) {
                $query->where('IdPaciente', $cuenta->IdPaciente);
            })
            ->whereHas('diagnostico', function ($query) use ($codigos) {
                $query->whereIn('CodigoCIE10', $codigos);
            })
            ->whereHas('subClasificacionDx', function ($query) {
                $query->where('Codigo', '!=', 'P');
            })
            ->get();
        foreach ($configs as $config) {
            $values[$config->Parametro] = null;
            $temps = $diagnosticos->filter(function ($item) use ($config) {
                return  in_array(trim($item->diagnostico->CodigoCIE10), $config->Codigo);
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = 1;
        }
        $values['Evaluado'] = 1;
        return response()->json($values);
    }

    public function diabetesTratamientoByCuenta(Request $request)
    {
        $cuenta = EpiCuentaAtencion::find($request->IdCuenta);
        $values = array();
        $configs = ConfigTratamiento::all();
        $codigos = $configs->pluck('Codigo')->toArray();
        $codigos = array_reduce($codigos, 'array_merge', array());
        $recetas = RecetaFarm::query()
            ->with(['detalles.item'])
            ->whereHas('atencion', function ($query) use ($cuenta) {
                $query->where('IdPaciente', $cuenta->IdPaciente);
            })
            ->whereHas('detalles', function ($query) use ($codigos) {
                $query->whereHas('item', function ($query) use ($codigos) {
                    $query->whereIn('Codigo', $codigos);
                });
            })
            ->get();
        $values['TratamientoNoMed'] = 1;
        foreach ($configs as $config) {
            $values[$config->Parametro] = null;
            $temps = $recetas->filter(function ($item) use ($config) {
                $exits = $item->detalles->filter(function ($detalle) use ($config) {
                    return in_array(trim($detalle->item->Codigo), $config->Codigo);
                });
                return $exits->count() > 0;
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = 1;
            $values['TratamientoNoMed'] = 0;
        }
        return response()->json($values);
    }

    public function diabetesAprobacionByCuenta(Request $request)
    {
        $cuenta = EpiCuentaAtencion::find($request->IdCuenta);
        $data = [
            'IdMedicoTratante' => $cuenta->Atencion->MedicoIngreso->IdMedico,
            'CmpMedicoTratante' => $cuenta->Atencion->MedicoIngreso->Colegiatura,
        ];
        return response()->json($data);
    }
}
