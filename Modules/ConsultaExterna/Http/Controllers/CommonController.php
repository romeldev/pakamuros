<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Common\Medico;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Support\Facades\Validator;
use Modules\ConsultaExterna\Models\HisLab;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\TipoReferencia;
use Modules\Programacion\Models\Consultorio;
use App\SIGH\Models\Common\MedicoEspecialidad;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;
use Modules\ConsultaExterna\Models\Odonto\Condicion;
use Modules\ConsultaExterna\Models\Odonto\EtapaVida;
use Modules\ConsultaExterna\Models\Odonto\Odontograma;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use App\Models\Configuracion\SubclasificacionDiagnostico;
use Modules\ConsultaExterna\Models\Odonto\NivelExpCaries;
use Modules\ConsultaExterna\Models\Odonto\NivelConsAzucar;
use Modules\ConsultaExterna\Models\Antecedentes\TipoSocial;
use Modules\ConsultaExterna\Models\Antecedentes\TipoAlergia;
use Modules\ConsultaExterna\Models\Odonto\NivelRiesgoCaries;
use Modules\ConsultaExterna\Models\Odonto\TipoSeccionDental;
use Modules\ConsultaExterna\Models\Antecedentes\TipoFamiliar;
use Modules\ConsultaExterna\Models\Odonto\NivelEstadoHigiene;
use Modules\ConsultaExterna\Models\Antecedentes\TipoAntecedente;
use Modules\ConsultaExterna\Models\Odonto\PlantillaIndHigOralSimp;
use Modules\ConsultaExterna\Http\Resources\CitaProgramacionMedicaResource;

class CommonController extends Controller
{
    public function indexdemo()
    {
        $records = Condicion::where('parent_id', null)->with('childs')->get();
        //dd($records->toArray());
    }

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    private function getMetaAdmisionForm($request)
    {
        $IdsTiposServicios = [1, 5];
        //$IdsTiposServicios = [2, 5];

        $data['tiposServicios'] = TipoServicio::whereIn('IdTipoServicio', $IdsTiposServicios)
            ->orderBy('Descripcion')
            ->displaySelect();

        $data['origenesAtencion'] = OrigenAtencion::whereIn('IdTipoServicio', $IdsTiposServicios)
            ->orderBy('Descripcion')
            ->displaySelect();



        $data['servicios'] = Servicio::whereIn('IdTipoServicio', $IdsTiposServicios)
            ->orderBy('Nombre')
            ->get()->map(function ($servicio) {
                return [
                    'text' => $servicio->Nombre,
                    'value' => $servicio->IdServicio,
                    'GeneraFuaEnCita' => $servicio->UsaGalenHos,
                ];
            });

        $data['fuentesFinanciamiento'] = FuenteFinanciamiento::where('esActivo', 1)
            ->whereIn('UtilizadoEn', [2, 3, 5])->orderBy('Descripcion')
            ->with('tarifas.tipoFinanciamiento')
            ->displaySelect();

        $data['tiposReferencia'] = TipoReferencia::query()
            ->orderBy('Descripcion')
            ->displaySelect();

        $data['medicos'] = Empleado::whereHas('medico')
            ->orderBy('ApellidoMaterno')
            ->orderBy('ApellidoPaterno')
            ->orderBy('Nombres')
            ->get()
            ->map(function ($empleado) {
                return [
                    'text' => $empleado->ApellidosNombres,
                    'value' => $empleado->medico->IdMedico
                ];
            });

        $data['tiposEdad'] = Edad::query()
            ->orderBy('Descripcion')
            ->displaySelect();


        $data['especialidades'] = Especialidad::whereHas('Servicios', function ($query) use ($IdsTiposServicios) {
            $query->whereIn('IdTipoServicio', $IdsTiposServicios);
        })
            ->with(['EspecialidadCe.ProductoConsulta', 'EspecialidadCe.ProductoInterconsulta'])
            ->orderBy('Nombre')
            ->get()
            ->map(function ($especialidad) {
                $productos = [];

                if (optional($especialidad->EspecialidadCe)->IdProductoConsulta) {
                    $productos[] = [
                        'value' => $especialidad->EspecialidadCe->ProductoConsulta->IdProducto,
                        'text' => $especialidad->EspecialidadCe->ProductoConsulta->Codigo . ' - ' . $especialidad->EspecialidadCe->ProductoConsulta->Nombre,
                    ];
                }
                if (optional($especialidad->EspecialidadCe)->IdProductoInterconsulta) {
                    $productos[] = [
                        'value' => $especialidad->EspecialidadCe->ProductoInterconsulta->IdProducto,
                        'text' => $especialidad->EspecialidadCe->ProductoInterconsulta->Codigo . ' - ' . $especialidad->EspecialidadCe->ProductoInterconsulta->Nombre,
                    ];
                }

                return [
                    'text' => $especialidad->Nombre,
                    'value' => $especialidad->IdEspecialidad,
                    'productos' => $productos,
                ];
            });

        $data['empleados'] = Empleado::DisplaySelect();

        $data['subClasificacionDx'] = SubClasificacionDx::DisplaySelect();


        return response()->json(['data' => $data]);
    }

    private function getMetaReporteHis(Request $request)
    {
        $servicios = Servicio::where('IdTipoServicio', TipoServicio::CONSULTA_EXTERNA)
            ->withoutAccents('Nombre')
            ->orderBy('Servicios.Nombre')
            ->get();

        $empleados = Empleado::has('Medico')->where('esActivo', true)
            ->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('Nombres')
            ->get();

        $data['medicos'] = $empleados->map(function ($empleado) {
            return [
                'IdEmpleado' => $empleado->IdEmpleado,
                'text' => $empleado->ApellidosNombres,
                'value' => $empleado->Medico->IdMedico
            ];
        });

        $data['servicios'] = $servicios->map(function ($servicio) {
            return [
                'value' => $servicio->IdServicio,
                'text' => $servicio->Nombre,
            ];
        });

        return response()->json($data);
    }

    public function getMetaCita($request)
    {
        $prograCallback = function ($query) use ($request) {
            $query->whereYear('Fecha', Carbon::parse($request->periodo)->year)
                ->whereMonth('Fecha', Carbon::parse($request->periodo)->month);
        };

        $data['especialidades'] = Especialidad::whereHas('programacionesMedicas', $prograCallback)
            ->with(['programacionesMedicas' => $prograCallback])
            ->orderBy('Nombre', 'ASC')
            ->get(['IdEspecialidad', 'Nombre'])
            ->transform(function ($especialidad) {
                return [
                    'value' => $especialidad->IdEspecialidad,
                    'text' => $especialidad->Nombre,
                    'IdMedicos' => array_values($especialidad->programacionesMedicas->pluck('IdMedico')->unique()->toArray()),
                ];
            });

        $data['servicios'] = Servicio::whereHas('Programaciones', $prograCallback)
            ->with(['Programaciones' => $prograCallback])
            ->orderBy('Nombre', 'ASC')
            ->get(['IdServicio', 'IdEspecialidad', 'Nombre'])
            ->transform(function ($servicio) {
                $temp = $servicio->Programaciones;
                return [
                    'IdServicio' => $servicio->IdServicio,
                    'IdEspecialidad' => $servicio->IdEspecialidad,
                    'Nombre' => $servicio->Nombre,
                    'IdMedicos' => array_values($temp->pluck('IdMedico')->unique()->toArray()),
                ];
            });

        $data['medicos'] = Medico::whereHas('programacionesMedicas', $prograCallback)
            ->with(['Empleado', 'Servicios'])
            ->get()
            ->transform(function ($medico) {
                return [
                    'IdMedico' => $medico->IdMedico,
                    'IdEmpleado' => $medico->IdEmpleado,
                    'ApellidosNombres' => $medico->empleado->ApellidosNombres,
                    'IdServicios' => array_values($medico->servicios->pluck('IdServicio')->unique()->toArray()),
                ];
            });

        return response()->json(['data' => $data]);
    }
    // public function getMetaCitaReporte($request)
    // {
    // Obtener todas las especialidades sin filtrar por programaciones  ``^^ÑÑ`^^^-
    //   $data['especialidades'] = Especialidad::with('programacionesMedicas')

    // ->orderBy('Nombre', 'ASC')
    //->get(['IdEspecialidad', 'Nombre'])
    //->transform(function ($especialidad) {
    //  return [
    //    'value' => $especialidad->IdEspecialidad,
    //  'text' => $especialidad->Nombre,
    // Obtener IdMedicos directamente sin programaciones
    //'IdMedicos' => array_values($especialidad->programacionesMedicas->pluck('IdMedico')->unique()->toArray()),
    //];
    //});

    // Obtener todos los servicios sin filtrar por programaciones
    //$data['servicios'] = Servicio::with('Programaciones')
    //->where('IdTipoServicio', 1)
    //->orderBy('Nombre', 'ASC')
    //->get(['IdServicio', 'IdEspecialidad', 'Nombre'])
    //->transform(function ($servicio) {
    //  return [
    //        'IdServicio' => $servicio->IdServicio,
    //      'IdEspecialidad' => $servicio->IdEspecialidad,
    //    'Nombre' => $servicio->Nombre,
    // Obtener IdMedicos directamente sin programaciones
    //  'IdMedicos' => array_values($servicio->Programaciones->pluck('IdMedico')->unique()->toArray()),
    //];
    //});

    // Obtener todos los médicos sin filtrar por programaciones
    //$data['medicos'] = Medico::with(['Empleado', 'Servicios'])
    //->get()
    //->transform(function ($medico) {
    //  return [
    //    'IdMedico' => $medico->IdMedico,
    //  'IdEmpleado' => $medico->IdEmpleado,
    //'ApellidosNombres' => $medico->Empleado->ApellidosNombres,
    // Obtener IdServicios directamente
    //'IdServicios' => array_values($medico->servicios->pluck('IdServicio')->unique()->toArray()),
    //];
    //});

    //  return response()->json(['data' => $data]);
    // }
    public function getMetaCitaReporte($request)
    {
        // Obtener las especialidades que tienen servicios con IdTipoServicio = 1 y idEstado = 1
        $data['especialidades'] = Especialidad::whereHas('servicios', function ($query) {
            $query->where('IdTipoServicio2', 1)
                ->where('Estado', 1);
        })
            ->with('programacionesMedicas')
            ->orderBy('Nombre', 'ASC')
            ->get(['IdEspecialidad', 'Nombre'])
            ->transform(function ($especialidad) {
                return [
                    'value' => $especialidad->IdEspecialidad,
                    'text' => $especialidad->Nombre,
                    // Obtener IdMedicos directamente sin programaciones
                    'IdMedicos' => array_values($especialidad->programacionesMedicas->pluck('IdMedico')->unique()->toArray()),
                ];
            });

        // Obtener los servicios que tienen IdTipoServicio = 1 y idEstado = 1
        $data['servicios'] = Servicio::with('Programaciones')
            ->where('IdTipoServicio', 1)
            ->where('idEstado', 1) // Agregamos el filtro por idEstado
            ->orderBy('Nombre', 'ASC')
            ->get(['IdServicio', 'IdEspecialidad', 'Nombre'])
            ->transform(function ($servicio) {
                return [
                    'IdServicio' => $servicio->IdServicio,
                    'IdEspecialidad' => $servicio->IdEspecialidad,
                    'Nombre' => $servicio->Nombre,
                    // Obtener IdMedicos directamente sin programaciones
                    'IdMedicos' => array_values($servicio->Programaciones->pluck('IdMedico')->unique()->toArray()),
                ];
            });

        // Obtener todos los médicos sin filtrar por programaciones
        $data['medicos'] = Medico::with(['Empleado', 'Servicios'])
            ->get()
            ->transform(function ($medico) {
                return [
                    'IdMedico' => $medico->IdMedico,
                    'IdEmpleado' => $medico->IdEmpleado,
                    'ApellidosNombres' => $medico->Empleado->ApellidosNombres,
                    // Obtener IdServicios directamente
                    'IdServicios' => array_values($medico->servicios->pluck('IdServicio')->unique()->toArray()),
                ];
            });

        return response()->json(['data' => $data]);
    }



    // public function getMetaCitaReporte($request)
    //     {
    //         // Obtener las especialidades que tienen servicios con IdTipoServicio = 1 y idEstado = 1
    //         $data['especialidades'] = Especialidad::whereHas('servicios', function ($query) {
    //             $query->where('IdTipoServicio2', 1)
    //                 ->where('Estado', 1);
    //         })
    //         ->with('programacionesMedicas')
    //         ->orderBy('Nombre', 'ASC')
    //         ->get(['IdEspecialidad', 'Nombre'])
    //         ->transform(function ($especialidad) {
    //             return [
    //                 'value' => $especialidad->IdEspecialidad,
    //                 'text' => $especialidad->Nombre,
    //                 // Obtener IdMedicos directamente sin programaciones
    //                 'IdMedicos' => array_values($especialidad->programacionesMedicas->pluck('IdMedico')->unique()->toArray()),
    //             ];
    //         });

    //         // Obtener los servicios que tienen IdTipoServicio = 1 y idEstado = 1
    //         $data['servicios'] = Servicio::with('Programaciones')
    //             ->where('IdTipoServicio', 1)
    //             ->where('idEstado', 1) // Agregamos el filtro por idEstado
    //             ->orderBy('Nombre', 'ASC')
    //             ->get(['IdServicio', 'IdEspecialidad', 'Nombre'])
    //             ->transform(function ($servicio) {
    //                 return [
    //                     'IdServicio' => $servicio->IdServicio,
    //                     'IdEspecialidad' => $servicio->IdEspecialidad,
    //                     'Nombre' => $servicio->Nombre,
    //                     // Obtener IdMedicos directamente sin programaciones
    //                     'IdMedicos' => array_values($servicio->Programaciones->pluck('IdMedico')->unique()->toArray()),
    //                 ];
    //             });

    //         // Obtener todos los médicos sin filtrar por programaciones
    //         $data['medicos'] = Medico::with(['Empleado', 'Servicios'])
    //             ->get()
    //             ->transform(function ($medico) {
    //                 return [
    //                     'IdMedico' => $medico->IdMedico,
    //                     'IdEmpleado' => $medico->IdEmpleado,
    //                     'ApellidosNombres' => $medico->Empleado->ApellidosNombres,
    //                     // Obtener IdServicios directamente
    //                     'IdServicios' => array_values($medico->servicios->pluck('IdServicio')->unique()->toArray()),
    //                 ];
    //             });

    //         return response()->json(['data' => $data]);
    //     }





    public function getCitaByCuenta($request)
    {
        //validar si la cuenta existe
        $validator = Validator::make($request->all(), [
            'idCuenta' => 'required',
        ]);
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $request->idCuenta);
        if (!$atencion) {
            $validator->errors()->add('IdCuenta', 'La cuenta no existe');
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($atencion->IdTipoServicio != 1) {
            $validator->errors()->add('IdCuenta', 'La cuenta no pertenece a consulta externa');
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $meta = [];
        if ($request->periodo !== $atencion->FechaIngreso->format('Y-m')) {
            $meta['periodo'] = $atencion->FechaIngreso->format('Y-m');
        }
        $programacion = ProgramacionMedica::withCount(['Citas' => function ($query) {
            $query->whereHas('Cuenta', function ($q) {
                $q->where('IdEstado', '<>', 9);
            });
        }])->firstWhere('IdProgramacion', $atencion->cita->IdProgramacion);
        $meta['IdMedico'] = $atencion->IdMedicoIngreso;
        $meta['IdServicio'] = $atencion->IdServicioIngreso;
        $meta['IdProgramacion'] = $atencion->cita->IdProgramacion;
        $meta['Programacion'] = CitaProgramacionMedicaResource::make($programacion);

        return response()->json($meta);
    }

    public function getProgramaciones($request)
    {
        // ini_set('memory_limit', '-1');
        //check if $request->IdMedico is array
        // $IdMedico = is_array($request->IdMedico) ? $request->IdMedico : [$request->IdMedico];

        $query = ProgramacionMedica::query()
            ->with(['Servicio'])
            ->withCount(['Citas' => function ($query) {
                $query->whereHas('Cuenta', function ($q) {
                    $q->where('IdEstado', '<>', 9);
                });
            }])
            // ->whereIn('IdMedico', $IdMedico)
            ->whereYear('Fecha', Carbon::parse($request->periodo)->year)
            ->whereMonth('Fecha', Carbon::parse($request->periodo)->month);

        isset($request->IdMedico) && $query->where('IdMedico', $request->IdMedico);
        isset($request->IdEspecialidad) && $query->where('IdEspecialidad', $request->IdEspecialidad);
        $programaciones = $query->get();


        $data['programaciones'] = CitaProgramacionMedicaResource::collection($programaciones);

        return response()->json(['data' => $data]);
    }
    public function getCitasReporte($request)
    {
        // ini_set('memory_limit', '-1');
        //check if $request->IdMedico is array
        // $IdMedico = is_array($request->IdMedico) ? $request->IdMedico : [$request->IdMedico];

        $query = MedicoEspecialidad::query()
            // ->with(['Servicio'])
            // ->withCount(['Citas' => function ($query) {
            //     $query->whereHas('Cuenta', function ($q) {
            //         $q->where('IdEstado', '<>', 9);
            //     });
            // }])
            // ->whereIn('IdMedico', $IdMedico)
            ->whereYear('Fecha', Carbon::parse($request->periodo)->year)
            ->whereMonth('Fecha', Carbon::parse($request->periodo)->month);

        isset($request->IdMedico) && $query->where('IdMedico', $request->IdMedico);
        isset($request->IdEspecialidad) && $query->where('IdEspecialidad', $request->IdEspecialidad);
        $programaciones = $query->get();


        $data['programaciones'] = CitaProgramacionMedicaResource::collection($programaciones);

        return response()->json(['data' => $data]);
    }

    public function getProgramacion($request)
    {
        $programacion = ProgramacionMedica::query()
            ->with(['Servicio'])
            ->withCount(['Citas' => function ($query) {
                $query->whereHas('Cuenta', function ($q) {
                    $q->where('IdEstado', '<>', 9);
                });
            }])
            ->where('IdProgramacion', $request->IdProgramacion)
            ->first();

        $data['programacion'] = CitaProgramacionMedicaResource::make($programacion);

        return response()->json(['data' => $data]);
    }

    private function getMetaCRUDOdonto($request)
    {
        $data = [];
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['etapas_vida'] = EtapaVida::DisplaySelect();
        $data['especialistas'] = User::DisplaySelect();
        $data['subclasificacionDiagnostico'] = SubclasificacionDiagnostico::WhereClasificacionIn([1])->DisplaySelect();

        return $data;
    }

    private function getMetaCRUDRiesgoCaries($request)
    {
        $data = [];
        $data['nivel_exp_caries'] = NivelExpCaries::DisplaySelect();
        $data['nivel_cons_azucar'] = NivelConsAzucar::DisplaySelect();
        $data['nivel_estado_hig'] = NivelEstadoHigiene::DisplaySelect();
        $data['nivel_riesgo_caries'] = NivelRiesgoCaries::DisplaySelect();
        $indHigOralIni = PlantillaIndHigOralSimp::where('plantilla_nro', '1')->Display();
        $indHigOralFin = PlantillaIndHigOralSimp::where('plantilla_nro', '2')->Display();
        $data['indice_hig_oral_ini'] = $indHigOralIni;
        $data['indice_hig_oral_fin'] = $indHigOralFin;
        return $data;
    }

    private function getOdontograma($request)
    {
        $data = [];
        $odonto = Odontograma::first();
        $data['odontograma'] =  $odonto->default_dientes;
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['secciones'] = TipoSeccionDental::get();

        return $data;
    }

    private function getMetaDiente($request)
    {
        $data = [];
        $data['condiciones'] = Condicion::DisplaySelect();
        $data['secciones'] = TipoSeccionDental::get();

        return $data;
    }

    public function getGestanteMeta($request)
    {
        $data['condicionMaterna'] = CondicionMaterna::DisplaySelect();

        return $data;
    }

    public function getMetaCuposOcupados($request)
    {
        $data['especialidades'] = Especialidad::DisplaySelect();
        return $data;
    }

    public function getMetaLabList()
    {
        $meta['hisLab']       = HisLab::where('Estado', '1')->displaySelect();
        return response()->json($meta);
    }
    public function getMetaReporteCitas($request)
    {
        // $data['departamentos'] = DepartamentoHospital::displaySelect();
        $data['especialidades'] = Especialidad::displaySelect();
        $data['servicios'] = Consultorio::DisplaySelectPc();
        return response()->json($data);
    }
    public function getMetaTipoAntecedenteList($request)
    {
        $data['tipos'] = TipoAntecedente::DisplaySelect();
        $data['parentesco'] = TipoFamiliar::DisplaySelect();
        $data['alergia'] = TipoAlergia::DisplaySelect();
        $data['social'] = TipoSocial::DisplaySelect();
        return $data;
    }
}
