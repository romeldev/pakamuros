<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\User;
use App\Models\Paciente;
use App\Models\Servicio;
use Illuminate\Http\Request;
use App\Models\Admision\TipoEdad;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Maestra\RecetaVia;
use Modules\CentroQuirurgico\Models\TiposRespiracion;
use Modules\Common\Models\Consultorio;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\FarmAlmacen;
use App\SIGH\Models\Maestra\RecetaDosis;
use Modules\Maestro\Models\TipoServicio;
use Illuminate\Support\Facades\Validator;
use Modules\CentroQuirurgico\Models\Sala;
use Modules\CentroQuirurgico\Models\Turno;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use Modules\CentroQuirurgico\Models\RQCargaLab;
use Modules\CentroQuirurgico\Models\SOPPEstado;
use Modules\Common\Models\CatalogoEspecialidad;
use Modules\CentroQuirurgico\Models\TipoDrenaje;
use Modules\CentroQuirurgico\Models\Complicacion;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\CentroQuirurgico\Models\TipoAnestesia;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;
use App\Models\Configuracion\FactCatalogoServicios;
use Modules\CentroQuirurgico\Models\DestinoPaciente;
use Modules\CentroQuirurgico\Models\RQPlanAnestesico;
use Modules\CentroQuirurgico\Models\TipoComplicacion;
use Modules\CentroQuirurgico\Models\TipoRecuentoGasa;
use Modules\CentroQuirurgico\Models\ConsecuenciaNotratamiento;
use Modules\CentroQuirurgico\Http\Resources\PacienteCQXDatosResource;
use Modules\CentroQuirurgico\Http\Resources\SOPSolicitudListResource;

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

    public function getMetaProgramacionDashboard($request)
    {
        $data['tiposAnestesia'] = TipoAnestesia::displaySelect();
        $data['destinosPaciente'] = DestinoPaciente::displaySelect();
        $data['tiposRecuentoGasas'] = TipoRecuentoGasa::displaySelect();
        $data['tiposDrenaje'] = TipoDrenaje::displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaCRUDComplicacion()
    {
        $meta['tipos_complicacion'] = TipoComplicacion::DisplaySelect();

        return response()->json($meta);
    }

    private function getMetaCRUDSolicitudSalaOpe()
    {
        $meta['usuarios'] = User::DisplaySelect();
        $meta['tipos_interv'] = ['A', 'B', 'C', 'D'];
        $complicaciones = Complicacion::DisplaySelect();
        //SORT BY TEXT
        $meta['complicaciones'] = $complicaciones->sortBy(function ($item) {
            return $item['text'];
        })->values()->all();
        $meta['consecuencias'] = ConsecuenciaNotratamiento::DisplaySelect();

        return response()->json($meta);
    }

    private function buscarCatalogoServicios(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'searchText' => 'required',
            'IdTipoFinanciamiento' => 'required|integer',
            'ptsCarga' => 'nullable|string',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $query = FactCatalogoServicios::select("IdProducto", "Codigo", "NoCubreSIS")
            ->withoutAccentsColumn("Nombre")
            ->whereHas('FactCatalogoServiciosHosp', function ($q) use ($request) {
                $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            })
            ->where('idEstado', '<>', 0);
        if (isset($request->ptsCarga)) {
            $pto_carga = explode(',', $request->ptsCarga);
            $query->whereHas('puntosCargaPivot', function ($q) use ($request, $pto_carga) {
                $q->whereIn('idPuntoCarga', $pto_carga);
            });
        }
        if (isset($request->searchBy) && strtolower($request->searchBy) == 'codigo') {
            $query->where('Codigo', 'like', '%' . $request->searchText . '%');
        } else {
            $query->whereWithoutAccents('Nombre', 'like', '%' . strtoupper($request->searchText) . '%');
        }
        $servicios = $query->orderBy('Nombre', 'ASC')->get();
        return response()->json($servicios);
    }


    private function getPacienteDatosAdicionales($request)
    {
        //create callback
        $callbackPrueba =  function ($qwr) {
            //hemoglobina, factorRh, grupoSanguineo
            $qwr->whereIn('clave_p', [18, 31, 32]);
        };
        $callbackExamen = function ($qwr) use ($callbackPrueba) {
            $qwr->with(['subexamenes', 'pruebas' => $callbackPrueba])->whereHas('pruebas', $callbackPrueba);
        };
        $callbackOrdenLab = function ($qwr) use ($callbackExamen) {
            $qwr->with(['examenes' => $callbackExamen])->whereHas('examenes', $callbackExamen);
            $qwr->orderBy('FechaCreacion', 'desc');
        };
        $callbackAtencion = function ($qwr) use ($callbackOrdenLab) {
            $qwr->with(['ordenesLaboratorio' => $callbackOrdenLab]);
            $qwr->orderBy('FechaIngreso', 'desc');
        };
        //atenciones.ordenesLaboratorio.examenes
        $paciente = Paciente::with(['atenciones' => $callbackAtencion])
            ->find($request->paciente_id);
        if (!$paciente) throw new \Exception("No se encontró al paciente");
        $atenciones = $paciente->atenciones->filter(function ($item) {
            return $item->ordenesLaboratorio->count() > 0;
        });
        $paciente->setRelation('atenciones', $atenciones);

        return response()->json(new PacienteCQXDatosResource($paciente));
    }

    private function gethistoricoSSSOP(Request $request)
    {
        $records = SOPSolicitud::where('atencion_id', $request->atencion_id)->get();
        $records = SOPSolicitudListResource::collection($records);
        return response()->json($records);
    }

    private function getCRUDProgramacionCab()
    {
        $meta['turnos'] = Turno::IsSOP()->DisplaySelect();

        return response()->json($meta);
    }

    private function getCRUDProgramacion()
    {
        $meta['turnos'] = Turno::IsNotSOP()->DisplaySelect();
        $meta['estados'] = SOPPEstado::DisplaySelect();
        $meta['tipos_edad'] = TipoEdad::DisplaySelect();

        return response()->json($meta);
    }

    private function getMetaReporteAnestesiologo()
    {
        $data['tiposAnestesia'] = TipoAnestesia::displaySelect();
        $data['tiposRecuentoGasa'] = TipoRecuentoGasa::displaySelect();
        $data['tiposDrenaje'] = TipoDrenaje::displaySelect();
        $data['destinosPaciente'] = DestinoPaciente::displaySelect();
        $data['consultoriosHosp'] = Consultorio::where('IdTipoServicio', TipoServicio::HOSPITALIZACION)->displaySelect();
        return response(['data' => $data]);
    }

    private function getMetaProgramacionForm()
    {
        $data['tiposAnestesia'] = TipoAnestesia::displaySelect();
        $data['especialidades'] = CatalogoEspecialidad::displaySelect();
        $data['salas'] = Sala::displaySelect();
        return response(['data' => $data]);
    }

    public function getMetaCirugiaSeguraForm()
    {
        $data['itemsEntrada']  = [
            ['Tipo' => 'check', 'Label' => 'Se ha marcado la zona a ser operada',],
            ['Tipo' => 'check', 'Label' => 'No se aplica',],
            ['Tipo' => 'check', 'Label' => 'Se ha completado la revisión de seguridad de la anestesia',],
            ['Tipo' => 'check', 'Label' => 'Oxímetro colocado en el panciente y funcionando',],
        ];
        $data['itemsPausa']  = [];
        $data['itemsSalida']  = [];
        return response(['data' => $data]);
    }


    public function getDisponibilidadSala($request)
    {
        $data = [];
        if ($request->Fecha && $request->IdSala) {

            $programaciones = Programacion::whereDate('FechaProg', $request->Fecha)
                ->where('IdSala', $request->IdSala)
                ->when($request->IdProgramacion, function ($q, $value) {
                    return $q->where('IdProgramacion', '<>', $value);
                })
                ->get();

            $maxOrden = 10;
            for ($i = 1; $i <= $maxOrden; $i++) {
                $programacion = $programaciones->firstWhere('Orden', $i);
                $data[] = [
                    'Orden' => $i,
                    'Disponible' => $programacion == null,
                    'IdProgramacion' => $programacion ? $programacion->IdProgramacion : null,
                ];
            }
        }

        return response()->json(['data' => $data]);
    }

    public function metaRQCardio()
    {
        $data['tiposRiesgos'] = \Modules\CentroQuirurgico\Models\RQTipoRiesgo::DisplaySelect();

        return response()->json($data);
    }

    public function metaRQAnestesio()
    {
        $data['tiposRiesgos'] = \Modules\CentroQuirurgico\Models\RQTipoRiesgo::DisplaySelect();
        $data['planesAnestesicos'] = RQPlanAnestesico::DisplaySelect();

        return response()->json($data);
    }

    public function diagnosticos(Request $request)
    {
        $itemsPerPage = $request->itemsPerPage ?? -1;
        $query = Diagnostico::select('IdDiagnostico', 'Descripcion', 'CodigoCIE10', 'EsActivo')
            ->when($request->search, function ($query) use ($request) {
                $search = trim($request->search);
                return $query->where(function ($q) use ($search) {
                    return $q->where('Descripcion', 'like', "%{$search}%")
                        ->orWhere('CodigoCIE10', 'like', "{$search}%")
                    ;
                });
            })
            ->orderBy('Descripcion', 'asc');

        $data = $query->paginate($itemsPerPage);
        return \Modules\CentroQuirurgico\Http\Resources\DiagnosticoResource::collection($data);
    }

    public function servicios(Request $request)
    {
        $itemsPerPage = $request->itemsPerPage ?? -1;
        $query = \App\SIGH\Models\Facturacion\CatalogoServicio::select('IdProducto', 'Nombre', 'Codigo', 'idEstado')
            ->when($request->search, function ($query) use ($request) {
                $search = trim($request->search);
                return $query->where(function ($q) use ($search) {
                    return $q->where('Nombre', 'like', "%{$search}%")
                        ->orWhere('Codigo', 'like', "{$search}%")
                    ;
                });
            })
            ->orderBy('Nombre', 'asc');

        $data = $query->paginate($itemsPerPage);
        return \Modules\CentroQuirurgico\Http\Resources\ServicioResource::collection($data);
    }

    private function getAtenciones(Request $request)
    {
        $hideFutures = $request->hideFutures;
        $query = \App\SIGH\Models\Common\Atencion::with([
            'cuenta',
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

            'medicoIngreso.empleado',
            'tipoServicio',
            'servicioIngreso',
            'datosAdicionales',
        ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');

        isset($hideFutures) && $hideFutures && $query->whereDate('FechaIngreso', '<=', date('Y-m-d'));
        isset($request->medicoId) && $query->where('IdMedicoIngreso', $request->medicoId);
        isset($request->servicioId) && $query->where('IdServicioIngreso', $request->servicioId);
        isset($request->IdCuentaAtencion) && $query->where('IdCuentaAtencion', $request->IdCuentaAtencion);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->doc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->doc);
        });
        isset($request->apellidos) && $query->whereHas('paciente', function ($q) use ($request) {
            $condition = "UPPER(CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ', PrimerNombre, ' ', SegundoNombre, ' ', TercerNombre))";
            $q->whereRaw("$condition like '%$request->apellidos%'");
        });

        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return \Modules\CentroQuirurgico\Http\Resources\AtencionShowResource::collection($meta);
    }

    private function metaRQCargaLab()
    {
        $meta['CamposLab'] = RQCargaLab::CamposLaboratorio();
        $meta['examenes'] = ExamenPlantilla::whereDoesntHave('parents')->DisplaySelect();
        return response()->json($meta);
    }

    private function getPruebasByExamenPlantilla(Request $request)
    {
        $examen = ExamenPlantilla::find($request->IdExamenPlantilla);
        $pruebas = $examen->AllPruebasPlantilla;
        return response()->json($pruebas);
    }

    private function getAtencionesSSOP($request)
    {
        $hideFutures = $request->hideFutures;
        $query = \App\SIGH\Models\Common\Atencion::with([
            "ServicioIngreso.Especialidad",
            "EstanciaActual",
            "Cuenta.Estado",
            "DatosAdicionales.SeguroSis",
            "Paciente.DocIdentidad",
            "FuenteFinanciamiento",
        ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');

        isset($hideFutures) && $hideFutures && $query->whereDate('FechaIngreso', '<=', date('Y-m-d'));
        isset($request->medicoId) && $query->where('IdMedicoIngreso', $request->medicoId);
        isset($request->servicioId) && $query->where('IdServicioIngreso', $request->servicioId);
        isset($request->IdAtencion) && $query->where('IdAtencion', $request->IdAtencion);
        isset($request->IdCuentaAtencion) && $query->where('IdCuentaAtencion', $request->IdCuentaAtencion);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->doc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->doc);
        });
        isset($request->apellidos) && $query->whereHas('paciente', function ($q) use ($request) {
            $condition = "UPPER(CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ', PrimerNombre, ' ', SegundoNombre, ' ', TercerNombre))";
            $q->whereRaw("$condition like '%$request->apellidos%'");
        });

        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return \Modules\CentroQuirurgico\Http\Resources\AtencionSSOPShowResource::collection($meta);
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

    public function getMetaFormRecetas($request)
    {
        $data['vias'] = RecetaVia::displaySelect();
        $data['dosis'] = RecetaDosis::displaySelect();
        $data['frecuencias'] = RecetaFrecuencia::all();
        $data['farmacias'] = FarmAlmacen::where('idTipoLocales', 'F')
            ->where('idEstado', 1)
            ->where('descripcion', 'like', 'FARMACIA%')
            ->displaySelect();

        return response()->json($data);
    }

    private function getMetaTiposRespiracionForm(Request $request)
    {
        $meta['tiposRespiracion'] = TiposRespiracion::displaySelect();
        return response()->json($meta);
    }
    private function insumos(Request $request)
    {
        // Validación de datos
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
    
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
    
        // Consulta usando Query Builder
        $recetas = DB::table('RecetaCabecera as rc')
            ->join('RecetaDetalle as rd', 'rc.idReceta', '=', 'rd.idReceta')
            ->join('FactCatalogoBienesInsumos as ci', 'ci.IdProducto', '=', 'rd.idItem')
            ->where('rc.IdAtencion', $request->IdAtencion)
            ->select('rd.idReceta', 'ci.Nombre')
            ->orderBy('ci.Nombre', 'ASC') // Ordenado por Nombre
            ->get();
    
        return response()->json($recetas);
    }
}
