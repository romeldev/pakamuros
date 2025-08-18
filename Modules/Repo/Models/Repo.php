<?php

namespace Modules\Repo\Models;

use App\Models\Admision\TipoEdad;
use App\Models\ModelBase;
use App\SIGH\Models\Common\CondicionPaciente;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\CondicionAlta;
use App\SIGH\Models\Maestra\DestinoAtencion;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\SIGH\Models\Maestra\Impresora;
use App\SIGH\Models\Maestra\MotivoInterconsulta;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoInterconsulta;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\ConsultaExterna\Models\HisLab;
use Modules\Emergencia\Models\FuncionBiologica;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Enfermeria\Models\CampoSubEscala;
use Modules\Enfermeria\Models\EscalaCrud;
use Modules\Enfermeria\Models\SubEscala;
use Modules\Enfermeria\Models\ValorCampo;
use Modules\Repo\Http\Resources\RepoDiagnosticoResource;
use Modules\Repo\Http\Resources\RepoEspecialidadResource;
use Modules\Repo\Http\Resources\RepoFuncionesBiologicasResource;
use Modules\Repo\Http\Resources\RepoMedicoResource;
use Modules\Repo\Http\Resources\RepoServicioResource;

class Repo extends ModelBase {

    public static function maestras()
    {
        $medicos = Medico::query()
        ->with([
            'Empleado' => function($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres', 'esActivo');
            },
            'Especialidades.Servicios',
            'Servicios',
        ])
        ->get();

        $servicios = Servicio::withoutAccents('Nombre')
            ->where('idEstado', Servicio::ESTADO_HABILITADO)
            ->with(['CodigoPrestacional', 'camasDisp'])
            ->get();

        $especialidades = Especialidad::where('Estado',Especialidad::ESTADO_HABILITADO)->get();
        $servicios->map(function($row) use ($especialidades) {
            $row->Especialidad = $especialidades->where('IdEspecialidad',$row->IdEspecialidad)->first();
            return $row;
        });

        $data['medicos'] = RepoMedicoResource::collection($medicos);
        $data['servicios'] = RepoServicioResource::collection($servicios);
        $data['especialidades'] = RepoEspecialidadResource::collection($especialidades);
        // $data['diagnosticos'] = RepoDiagnosticoResource::collection($diagnosticos);


        $data['tiposFinanciamiento'] = TipoFinanciamiento::orderBy('Descripcion')->get();
        $data['fuentesFinanciamiento'] = FuenteFinanciamiento::with('tarifas')->get();


        $data['diagnosticos'] = RepoEspecialidadResource::collection($especialidades);
        $data['ordenesDx'] = OrdenDx::all();
        $data['subclasificacionesDx'] = SubClasificacionDx::whereNotIn('IdSubclasificacionDx', [301, 302])->get();

        $data['triajeValoresNormales'] = TriajeValorNormal::all();

        $data['puntosOrdenesMedicas'] = PuntoCarga::recetasProcedimientos()
            // ->with('CatalogoPaquetes')
            ->where('GeneraOrdenMedica', true)
            ->get()->map(function ($item) {
            return [
                'IdPuntoCarga' => $item->IdPuntoCarga,
                'Descripcion'  => $item->Descripcion,
                'TipoPunto'  => $item->TipoPunto,
                'TienePaquetes'  => $item->CatalogoPaquetes->count()>0,
            ];
        });

        $data['tiposEdad'] = TipoEdad::displaySelect();

        $data['destinosAtencion'] = DestinoAtencion::all();
        $data['origenesAtencion'] = OrigenAtencion::all();
        $data['tiposServicios'] = TipoServicio::all();

        $data['printers'] = Impresora::all()->map(function($printer) {
            return [
                'IdImpresora' => $printer->IdImpresora,
                'Nombre' => $printer->Nombre,
                'Conexion' => $printer->Conexion,
                'Online' => false,
                'OnlineStatus' => 'offline',
            ];
        });

        $data['labList'] = HisLab::where('Estado', 1)->displaySelect();
        $data['tiposCondicionPaciente'] = CondicionPaciente::all();
        $data['condicionesAlta'] = CondicionAlta::all();

        $data['funcionesBiologicas'] = RepoFuncionesBiologicasResource::collection(FuncionBiologica::with(['Valores','Valores.Categoria'])->where('Activo',true)
                                                        ->get());


        return $data;
    }

    public static function escalas()
    {
        // Obtener todas las escalas
        $data['escalasList'] = EscalaCrud::with(['tipoEdadMenor', 'tipoEdadMayor'])->get()->map(function ($item) {
            return [
                'Id' => $item->Id,
                'Descripcion' => $item->Descripcion,
                'Menor' => $item->Menor,
                'Mayor' => $item->Mayor,
                'IdEdadMenor' => $item->IdEdadMenor,
                'IdEdadMayor' => $item->IdEdadMayor,
                'UnidadMenor' => $item->tipoEdadMenor->Descripcion ?? null,
                'UnidadMayor' => $item->tipoEdadMayor->Descripcion ?? null,
            ];
        });

        // Obtener todas las subescalas
        $data['subescalasList'] = SubEscala::all()->map(function ($item) {
            return [
                'IdSubescala' => $item->IdSubescala,
                'Descripcion' => $item->Descripcion,
                'IdEscala' => $item->IdEscala,
            ];
        });

        $data['camposList'] = CampoSubEscala::all()
        ->groupBy('Idsubescala')
        ->map(function ($campos) {
            return $campos->map(function ($item) {
                return [
                    'IdCampo' => $item->IdCampo,
                    'Descripcion' => $item->Descripcion,
                    'Idsubescala' => $item->Idsubescala,
                ];
            })->values(); // 🔹 Asegura que sea un array
        })
        ->toArray(); // 🔹 Convierte todo a un array


        // Obtener todos los valores de ValorCampo
        $data['valoresCampoList'] = ValorCampo::all()
        ->groupBy('IdCampo')
        ->map(function ($valores) {
            return $valores->map(function ($item) {
                return [
                    'IdValorCampo' => $item->IdValorCampo,
                    'Descripcion' => $item->Descripcion,
                    'Valor' => $item->Valor,
                    'IdCampo' => $item->IdCampo,
                ];
            })->values(); // Convierte cada grupo a un array
        })
        ->toArray(); // Convierte todo a un array para evitar errores en Vuex

        return $data;
    }
}
