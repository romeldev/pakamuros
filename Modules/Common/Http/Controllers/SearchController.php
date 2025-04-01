<?php

namespace Modules\Common\Http\Controllers;

use App\Services\PkCenter;
use Illuminate\Http\Request;
use App\Services\ConsultaSis;
use App\Services\ConsultaReniec;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\Diagnostico;
use Modules\SISPRO\Models\Maestra\Cpms;
use App\SIGH\Models\Maestra\CentroPoblado;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\SISPRO\Models\Maestra\Preventivo;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\CentroQuirurgico\Models\SetEquipoRopa;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use Modules\Common\Http\Resources\RecetaFarmResource;
use Modules\Common\Http\Resources\Search\CpmsResource;
use Modules\Common\Http\Resources\Search\DistritoResource;
use Modules\Common\Http\Resources\Search\EmpleadoResource;
use Modules\Common\Http\Resources\Search\PacienteResource;
use Modules\Common\Http\Resources\Search\ServicioResource;
use Modules\Common\Http\Requests\Search\ConsultaSisRequest;
use Modules\CentroQuirurgico\Models\InstrumentosQuirurgicos;
use Modules\Common\Http\Resources\Search\PreventivoResource;
use Modules\CentroQuirurgico\Models\SetMaterialesQuirurgicos;
use Modules\Common\Http\Requests\Search\ColegioMedicoRequest;
use Modules\Common\Http\Resources\Search\DiagnosticoResource;
use Modules\Common\Http\Requests\Search\ConsultaReniecRequest;
use Modules\Common\Http\Resources\Search\CentroPobladoResource;
use Modules\Common\Http\Resources\Search\EstablecimientoResource;
use Modules\CentroQuirurgico\Http\Resources\SetEquipoRopaResource;
use Modules\CentroQuirurgico\Models\SetDetalleMaterialesQuirurgicos;
use Modules\Common\Http\Resources\Search\ConsultaPacienteReniecResource;
use Modules\Common\Http\Resources\Search\EstablecimientoNoMinsaResource;
use Modules\CentroQuirurgico\Http\Resources\InstrumentoQuirurgicoResource;
use Modules\CentroQuirurgico\Http\Resources\SetMaterialQuirurgicoResource;
use Modules\CentroQuirurgico\Http\Resources\SetDetalleMaterialQuirurgicoResource;


class SearchController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->func;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function cpms(Request $request)
    {
        $data = CatalogoServicio::query()
            ->when($request->Descripcion, function($q, $value) {
                $q->where('Nombre', 'like', "%{$value}%");
            })
            ->when($request->Codigo, function($q, $value) {
                $q->where('Codigo', 'like', "%{$value}%");
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return CpmsResource::collection($data);
    }

    public function smis(Request $request)
    {
        $data = Preventivo::query()
            ->when($request->Descripcion, function($q, $value) {
                $q->where('Descripcion', 'like', "%{$value}%");
            })
            ->when($request->Codigo, function($q, $value) {
                $q->where('Codigo', 'like', "%{$value}%");
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage ?? 10);

        return PreventivoResource::collection($data);
    }


    public function distritos($request)
    {
        $data = Distrito::query()
            ->with(['Provincia.Departamento'])
            ->when($request->Nombre, function($q, $value) {
                $q->where('Nombre', 'like', "%{$value}%");
            })
            ->when($request->Codigo, function($q, $value) {
                $q->where('IdDistrito', 'like', "%{$value}%");
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return DistritoResource::collection($data);
    }

    public function centrosPoblados($request)
    {
        $data = CentroPoblado::query()
            ->with(['Distrito'])
            ->when($request->Codigo, function($q, $value) {
                $q->where('IdCentroPoblado', 'like', "%{$value}%");
            })
            ->when($request->Nombre, function($q, $value) {
                $q->where('Nombre', 'like', "%{$value}%");
            })
            ->when($request->IdDistrito, function($q, $value) {
                $q->where('IdDistrito', $value);
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return CentroPobladoResource::collection($data);
    }

    public function pacientes(Request $request)
    {
        $esNumero = preg_match('/^\d{8,12}$/', $request->BuscarTexto)===1;


        $data = Paciente::query()
            ->when($esNumero, function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            }, function ($query) use ($request) {
                $apellidosNombres = str_replace(' ', '', $request->BuscarTexto);
                return $query->whereRaw("concat(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre) like '%$apellidosNombres%'");
            })
            ->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('PrimerNombre')
            ->orderBy('SegundoNombre')
            ->paginate($request->itemsPerPage ?? 10);

        return PacienteResource::collection($data);
    }


    public function establecimientos(Request $request)
    {
        $esMinsa = $request->NoMinsa==='false' || $request->NoMinsa=='0';

        if ($esMinsa) {
            $data = Establecimiento::query()
                ->with(['Distrito.Provincia.Departamento'])
                ->when($request->IdDepartamento, function($q) use ($request) {
                    $q->whereHas('Distrito.Provincia', function($q) use ($request) {
                        $q->where('IdDepartamento', $request->IdDepartamento);
                    });
                })
                ->when($request->IdProvincia, function($q) use ($request) {
                    $q->whereHas('Distrito', function($q) use ($request) {
                        $q->where('IdProvincia', $request->IdProvincia);
                    });
                })
                ->when($request->IdDistrito, function($q) use ($request) {
                    $q->where('IdDistrito', $request->IdDistrito);
                })
                ->when($request->Nombre, function($q) use ($request) {
                    $q->where('Nombre', 'like', "%{$request->Nombre}%");
                })
                ->when($request->Codigo, function($q) use ($request) {
                    $q->where('Codigo', $request->Codigo);
                })
                ->paginate($request->itemsPerPage ?? 10);

            return EstablecimientoResource::collection($data);
        }else {
            $data = EstablecimientoNoMinsa::query()
                ->with(['Distrito.Provincia.Departamento'])
                ->when($request->IdDepartamento, function($q) use ($request) {
                    $q->whereHas('Distrito.Provincia', function($q) use ($request) {
                        $q->where('IdDepartamento', $request->IdDepartamento);
                    });
                })
                ->when($request->IdProvincia, function($q) use ($request) {
                    $q->whereHas('Distrito', function($q) use ($request) {
                        $q->where('IdProvincia', $request->IdProvincia);
                    });
                })
                ->when($request->IdDistrito, function($q) use ($request) {
                    $q->where('IdDistrito', $request->IdDistrito);
                })
                ->when($request->Nombre, function($q) use ($request) {
                    $q->where('Nombre', 'like', "%{$request->Nombre}%");
                })
                ->when($request->Codigo, function($q) use ($request) {
                    $q->where('Codigo', $request->Codigo);
                })
                ->paginate($request->itemsPerPage ?? 10);

            return EstablecimientoNoMinsaResource::collection($data);
        }
    }

    public function consultaSis(ConsultaSisRequest $request)
    {
        if($request->Opcion==1) {
            $consultaSis = new ConsultaSis();
            $data = $consultaSis->consultaDocumento($request->TipoDocumento, $request->NroDocumento);
            return response()->json(['data' => $data]);
        }

        if($request->Opcion==2) {
            $consultaSis = new ConsultaSis();
            $data = $consultaSis->consultaContrato($request->Disa, $request->TipoFormato, $request->NroContrato, $request->Correlativo);
            return response()->json(['data' => $data]);
        }
    }

    public function consultaReniec(ConsultaReniecRequest $request)
    {
        $consultaReniec = new ConsultaReniec();
        $data = $consultaReniec->consultaDocumento($request->NroDocumento);

        if($data['success']===false) {
            return response()->json(['data' => null]);
        }

        $paciente = Paciente::fillFromReniec($data['data']);
        return new ConsultaPacienteReniecResource($paciente);
    }

    public function colegioMedico(ColegioMedicoRequest $request)
    {
        $pkCenter = new PkCenter();

        $data = $pkCenter->consultaColegioMedico(
            $request->TipoConsulta,
            $request->NroColegiatura,
            $request->ApellidoPaterno,
            $request->ApellidoMaterno,
            $request->Nombres
        );

        return response()->json($data);
    }


    public function diagnosticos(Request $request)
    {
        $data = Diagnostico::query()
            ->when($request->search, function($q, $value){
                $q->where('Descripcion', 'like', "%{$value}%")
                    ->orWhere('CodigoCIE10', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return DiagnosticoResource::collection($data);
    }
    //se agrego
    public function recetas(Request $request)
    {
        $data = RecetaFarm::query()
            ->when($request->search, function($q, $value){
                $q->where('idReceta', 'like', "%{$value}%")
                    ->orWhere('idCuentaAtencion', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return RecetaFarmResource::collection($data);
    }

    public function servicios(Request $request)
    {
        $data = CatalogoServicio::query()
            ->when($request->search, function($q, $value){
                $q->where('Nombre', 'like', "%{$value}%")
                    ->orWhere('Codigo', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return ServicioResource::collection($data);
    }


    //PARA FCTURA CATALOGO PAQUETE -------------------------------------------------------------
    public function medicamentosPaquetes(Request $request)
    {
        $data = CatalogoBienInsumo::query()
            ->when($request->nombreProducto, function($q, $value){
                $q->where('Nombre', 'like', "%{$value}%")
                    ->orWhere('Codigo', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return ServicioResource::collection($data);
    }

    public function serviciosPaquetes(Request $request)
    {
        $data = CatalogoServicio::query()
            ->when($request->nombreProducto, function($q, $value){
                $q->where('Nombre', 'like', "%{$value}%")
                    ->orWhere('Codigo', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return ServicioResource::collection($data);
    }


    //Se agrego
    public function enfermeros(Request $request)
    {
        $data = Empleado::query()
            ->where('IdTipoEmpleado', 19) // Filtrar solo enfermeros
            ->when($request->search, function ($q, $value) {
                $q->where('Nombres', 'like', "%{$value}%")
                ->orWhere('ApellidoPaterno', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return EmpleadoResource::collection($data);
    }
    // public function instrumentos(Request $request)
    // {
    //     $data = InstrumentosQuirurgicos::query()
    //         ->where('IdTipoInstrumento', 1) // Filtrar solo enfermeros
    //         ->when($request->search, function ($q, $value) {
    //             $q->where('Nombre', 'like', "%{$value}%")
    //             ->orWhere('Codigo', 'like', "%{$value}%");
    //         })
    //         ->paginate($request->itemsPerPage ?? 10);

    //     return InstrumentoQuirurgicoResource::collection($data);
    // // }
    // public function equiposs(Request $request)
    // {
    //     $data = InstrumentosQuirurgicos::query()
    //         ->where('IdTipoInstrumento', 2) // Filtrar solo enfermeros
    //         ->when($request->search, function ($q, $value) {
    //             $q->where('Nombre', 'like', "%{$value}%")
    //             ->orWhere('Codigo', 'like', "%{$value}%");
    //         })
    //         ->paginate($request->itemsPerPage ?? 10);

    //     return InstrumentoQuirurgicoResource::collection($data);
    // }
    public function equipos(Request $request)
    {
        // Realizamos la consulta dinámica de los 'SetMaterialesQuirurgicos'
        $data = SetEquipoRopa::query()
            ->when($request->search, function ($query, $value) {
                // Filtrar los registros que coincidan con el valor de búsqueda en el campo 'Nombre'
                $query->where('Nombre', 'like', "%{$value}%");
            })
            ->with('detalles.instrumentos') // Cargamos la relación 'detalles' e 'instrumentos'
            ->paginate($request->itemsPerPage ?? 10); // Paginamos los resultados

        // Retornamos los datos utilizando el recurso
        return SetEquipoRopaResource::collection($data);
    }
    // public function instrumentoss(Request $request)
    // {
    //     $data = SetMaterialesQuirurgicos::query()
    //         ->when($request->search, function ($q, $value) {
    //             $q->where('Nombre', 'like', "%{$value}%");
    //          //   ->orWhere('Codigo', 'like', "%{$value}%");
    //         })
    //         ->paginate($request->itemsPerPage ?? 10);

    //     return SetMaterialQuirurgicoResource::collection($data);
    // }
    public function instrumentos(Request $request)
    {
        // Realizamos la consulta dinámica de los 'SetMaterialesQuirurgicos'
        $data = SetMaterialesQuirurgicos::query()
            ->when($request->search, function ($query, $value) {
                // Filtrar los registros que coincidan con el valor de búsqueda en el campo 'Nombre'
                $query->where('Nombre', 'like', "%{$value}%");
            })
            ->with('detalles.instrumentos') // Cargamos la relación 'detalles' e 'instrumentos'
            ->paginate($request->itemsPerPage ?? 10); // Paginamos los resultados

        // Retornamos los datos utilizando el recurso
        return SetMaterialQuirurgicoResource::collection($data);
    }
    
}
