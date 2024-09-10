<?php

namespace App\Http\Controllers\Laboratorio;

use App\User;
use Exception;
use Carbon\Carbon;
use App\Models\Examen;
use App\Models\Prueba;
use App\Models\Auditoria;
use App\Classes\MPDFClass;
use Illuminate\Http\Request;
use App\Models\ExamenPlantilla;
use App\Models\OrdenLaboratorio;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Models\Parametro;
use Illuminate\Support\Facades\Cache;
use App\Events\Laboratorio\OrdenEvent;
use Illuminate\Support\Facades\Session;
use App\Models\Laboratorio\AreaLaboratorio;
use Modules\Laboratorio\Jobs\AudDelExamJob;
use App\Exports\ProduccionLaboratorioExport;
use Modules\Laboratorio\Jobs\AudDelOrdenLabJob;
use App\Http\Requests\OrdenLaboratorioStoreRequest;
use Modules\Laboratorio\Http\Resources\OrdenListResources;

class OrdenLaboratorioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $pagesize = $request->pagesize;
        $ordenes = OrdenLaboratorio::orderBy('IdOrdenLaboratorio', 'desc')->withCount('customviews')
            ->paginate($pagesize);
        if (!$ordenes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'ordenes' => $ordenes];
        } else {
            return ['status' => 200, 'message' => 'OK', 'ordenes' => $ordenes];
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function incompleteList()
    {
        $ordenes = OrdenLaboratorio::without('areas', 'tipoServicio')->select('IdOrdenLaboratorio')
            ->whereRaw("OrdenesLaboratorio.FechaCreacion >= DATEADD(WEEK, -1, GETDATE()) AND OrdenesLaboratorio.Estado != 'Completado'")
            ->count();
        return ['status' => 200, 'message' => 'OK', 'ordenes' => $ordenes ?? ['CANT' => "0"]];
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OrdenLaboratorioStoreRequest $request)
    {
        try {
            DB::beginTransaction();
            $IdEmpleado = $request->IdEmpleado;
            $IdReceta = $request->IdReceta ?? ($request->TipoReferencia === 'N° Orden' ? $request->CodigoReferencia : null);
            $request->merge([
                'empleado_id'        => $IdEmpleado,
                'IdReceta' => $IdReceta,
            ]);
            $orden = OrdenLaboratorio::create($request->all());
            $IdOrdenLaboratorio = $orden->IdOrdenLaboratorio;
            (\Modules\Laboratorio\Models\v1\Orden::find($IdOrdenLaboratorio))->despacharReceta();
            foreach ($request->examenes as $key => $value) {
                $this->clonaExamen($value, $IdOrdenLaboratorio, $IdEmpleado);
            }
            Auditoria::Registrar($IdEmpleado, 'OrdenesLaboratorio', 'Registrar',  $IdOrdenLaboratorio);

            $orden->EstadoImpresion = 'No Impreso';
            $orden->save();
            $orden->insertInInterfazado();
            DB::commit();
        } catch (Exception $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        event(new OrdenEvent($IdOrdenLaboratorio, "Registrar", $IdEmpleado));
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function completarOrden(Request $request)
    {
        $estado = 'Completado';
        $user_id = auth()->user()->IdEmpleado;
        try {
            DB::beginTransaction();
            foreach ($request->examenes as $key => $area) {
                foreach ($area as $key => $value) {
                    if ($value['child']) {
                        $examen = Examen::find($value['IdExamen']);
                        $this->saveExamen($value, $examen, $user_id);
                        if ($examen->IdEmpleadoValido === NULL) {
                            $estado = 'Procesando';
                        }
                    } else {
                        foreach ($value['subexamenes'] as $key => $subexamen) {
                            $examen = Examen::find($subexamen['IdExamen']);
                            $this->saveExamen($subexamen, $examen, $user_id);
                            if ($examen->IdEmpleadoValido === NULL) {
                                $estado = 'Procesando';
                            }
                        }
                    }
                }
            }
            DB::table('OrdenesLaboratorio')
                ->where('IdOrdenLaboratorio', $request->IdOrdenLaboratorio)
                ->update(['Estado' => $estado]);
            DB::commit();
            auditStore('OrdenesLaboratorio', 'Resultado', $request->IdOrdenLaboratorio, null, true, $user_id);
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Cache::forget('OL.ExamenesPorIdOL.' . $request->IdOrdenLaboratorio);
        event(new OrdenEvent((int)$request->IdOrdenLaboratorio, "Resultado", $user_id));
        return ['status' => 200, 'message' => 'Registro actualizado'];
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function completarExamen(Request $request)
    {
        $value = $request->examen;
        $examen = Examen::find($value['IdExamen']);
        $idOrdenLaboratorio = $value['IdOrdenLaboratorio'];
        $user_id = auth()->user()->IdEmpleado;
        try {
            DB::beginTransaction();
            $this->saveExamen($value, $examen, $user_id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Cache::forget('OL.ExamenesPorIdOL.' . $idOrdenLaboratorio);
        event(new OrdenEvent((int)$idOrdenLaboratorio, "Resultado", $user_id));
        return ['status' => 200, 'message' => 'Registro actualizado'];
    }

    /**
     * Retorna un pdf con los resultados de examenes de una orden de paciente
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function ExportPDF(OrdenLaboratorio $orden, Request $request)
    {
        $user = Auth::user();
        $usuarioGenera = $user->FullName;
        $onlyview = (bool)$request->onlyview ?? false;
        $canSeeCondifencial = $user->canCargo("Ver examenes confidenciales (Laboratorio)");
        $idOrden = $orden->IdOrdenLaboratorio;
        $query =   Examen::where('IdOrdenLaboratorio', $idOrden)
            ->whereNull('Examenes.examen_id')
            ->whereNull('Examenes.custom_view')
            ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }]);
        if (!$canSeeCondifencial) {
            $query = $query->ExcludeConfidenciales();
        }
        $items = $query->get()->groupBy('areaLaboratorio.Nombre');
        // 1.-
        $Parametro = Parametro::where('Codigo', 'HOSPITAL')->first();//agregado

        $datosGenerales = Parametro::where('Tipo', 'DATOS_GENERALES')->get();//AGREGADO
        $getValue = function ($codigo) use ($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre = $getValue('NOMBRE');
        $ruc = $getValue('RUC_EESS');
        $direccion = $getValue('DIRECCION');
        $telefono = $getValue('TELEFONO');

        $logo='storage/' . $Parametro->ValorTexto;
        //END
        
        $pdf = new MPDFClass();
        if ($onlyview) {
            $watermark = $user->generateWatermark();
            $pdf->getMpdf()->SetWatermarkImage($watermark, 0.12, 'P', 'P');
        } else {
            // $pdf->getMpdf()->SetWatermarkImage(asset("img/hosp-svg.jpg"), 0.1, 'F', 'P');
            //2.-
            $pdf->getMpdf()->SetWatermarkImage(asset($logo), 0.1, 'F', 'P');//END
        }
//        $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden'));
        //3.-
        $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden','nombre','logo'));//END
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . "Generado por: " . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pageBreaker = true;
        $cantSinPlantilla = count($items);
        if ($cantSinPlantilla > 0) {
            $pdf->loadView('pdf.laboratorio.exportarResultadoPorAreaMPDF', compact('orden', 'items'));
        }
        $items =   Examen::where('IdOrdenLaboratorio', $idOrden)
            ->whereNull('examen_id')
            ->whereNotNull('custom_view')
            ->with([
                'pruebas',
                'areaLaboratorio',
                'empleadoValido' => function ($query) {
                    $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                }
            ])
            ->get()
            ->groupBy('areaLaboratorio.Nombre', true);

        $p_area = null;
        $num = 0;
        foreach ($items as $akey => $area) {
            foreach ($area as $plkey => $plantilla) {
                if ($p_area === $akey) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($p_area === null) {
                    $p_area = $akey;
                } elseif ($p_area != $akey) {
                    $p_area = $akey;
                }
                if ($cantSinPlantilla === 0 || $plantilla->child) {
                    $pageBreaker = false;
                } elseif (!$plantilla->child) {
                    $pageBreaker = true;
                }
                $pdf->addView('pdf.laboratorio.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'), [], $pageBreaker);
            }
        }
        Auditoria::Registrar($user->IdEmpleado, 'OrdenesLaboratorio', 'Descargo', $orden->IdOrdenLaboratorio);
        $pdf->stream();
    }

    public function ExportByCuenta($idcuenta)
    {
        $user = Auth::user();
        $ordenes = OrdenLaboratorio::where('id_atencion', $idcuenta)->get();
        $onlyview = false;
        $pdf = new MPDFClass();
        foreach ($ordenes as $key => $orden) {
            $idOrden = $orden->IdOrdenLaboratorio;
            $query =   Examen::where('IdOrdenLaboratorio', $idOrden)
                ->whereNull('Examenes.examen_id')
                ->whereNull('Examenes.custom_view')
                ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                    $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                }]);
            $items = $query->get()->groupBy('areaLaboratorio.Nombre');

            $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden'));
            $pageBreaker = true;
            $cantSinPlantilla = count($items);
            if ($cantSinPlantilla > 0) {
                $pdf->loadView('pdf.laboratorio.exportarResultadoPorAreaMPDF', compact('orden', 'items'));
            }
            $items =   Examen::where('IdOrdenLaboratorio', $idOrden)
                ->whereNull('examen_id')
                ->whereNotNull('custom_view')
                ->with([
                    'pruebas',
                    'areaLaboratorio',
                    'empleadoValido' => function ($query) {
                        $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                    }
                ])
                ->get()
                ->groupBy('areaLaboratorio.Nombre', true);

            $p_area = null;
            $num = 0;
            foreach ($items as $akey => $area) {
                foreach ($area as $plkey => $plantilla) {
                    if ($p_area === $akey) {
                        $num++;
                    } else {
                        $num = 0;
                    }
                    if ($p_area === null) {
                        $p_area = $akey;
                    } elseif ($p_area != $akey) {
                        $p_area = $akey;
                    }
                    if ($cantSinPlantilla === 0 || $plantilla->child) {
                        $pageBreaker = false;
                    } elseif (!$plantilla->child) {
                        $pageBreaker = true;
                    }
                    $pdf->addView('pdf.laboratorio.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'), [], $pageBreaker);
                }
            }
        }

        $pdf->stream();
    }
    /**
     * Retorna un pdf con los resultados de examenes de una orden de paciente
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function ExportPDFPorArea(OrdenLaboratorio $orden, $area)
    {

        $user = Auth::user();
        $canSeeCondifencial = $user->canCargo("Ver examenes confidenciales (Laboratorio)");
        $idOrden = $orden->IdOrdenLaboratorio;
        $query =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['Examenes.examen_id', '=', null], ['Examenes.IdAreaLaboratorio', $area], ['Examenes.custom_view', '=', NULL]])
            ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])
            ->withCount('pruebas');

        if (!$canSeeCondifencial) {
            $query = $query->ExcludeConfidenciales();
        }
        $items = $query->get()
            ->groupBy('areaLaboratorio.Nombre');


   // 1.-
        $Parametro = Parametro::where('Codigo', 'HOSPITAL')->first();//agregado

        $datosGenerales = Parametro::where('Tipo', 'DATOS_GENERALES')->get();//AGREGADO
        $getValue = function ($codigo) use ($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre = $getValue('NOMBRE');
        $ruc = $getValue('RUC_EESS');
        $direccion = $getValue('DIRECCION');
        $telefono = $getValue('TELEFONO');

        $logo='storage/' . $Parametro->ValorTexto;
        

        $usuarioGenera = $user->FullName;
        $pdf = new MPDFClass();
        $watermark = $user->generateWatermark();
        $pdf->getMpdf()->SetWatermarkImage($watermark, 0.12, 'P', 'P');

        //set watermark
        $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden','logo','nombre'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|Generado por: ' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pageBreaker = true;
        $cantSinPlantilla = count($items);
        if ($cantSinPlantilla > 0) {
            $pdf->loadView('pdf.laboratorio.exportarResultadoPorAreaMPDF', compact('orden', 'items','logo'));
        }
        $items =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['examen_id', '=', null], ['IdAreaLaboratorio', $area], ['custom_view', '!=', NULL]])
            ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])->get()->groupBy('areaLaboratorio.Nombre', true);

        $p_area = null;
        $num = 0;
        foreach ($items as $akey => $area) {
            foreach ($area as $plkey => $plantilla) {
                if ($p_area === $akey) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($p_area === null) {
                    $p_area = $akey;
                } elseif ($p_area != $akey) {
                    $p_area = $akey;
                }
                if ($cantSinPlantilla === 0 || $plantilla->child) {
                    $pageBreaker = false;
                } elseif (!$plantilla->child) {
                    $pageBreaker = true;
                }
                $pdf->addView('pdf.laboratorio.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'), [], $pageBreaker);
            }
        }
        $pdf_path = $orden->DescripcionProcedencia . ' -  ' . $orden->ApellidosNombres;
        Auditoria::Registrar($user->IdEmpleado, 'OrdenesLaboratorio', 'Descargo', $orden->IdOrdenLaboratorio);

        return $pdf->stream($pdf_path . ' - ' . date('Y-m-d', strtotime($orden->FechaCreacion)) . "- N° " . $orden->IdOrdenLaboratorio . '.pdf');
    }
    /**
     * Retorna un pdf con los resultados de examenes de una orden de paciente usando una vista personalizada
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function CustomReports(Request $request)
    {
        $idOrden = $request->idordenlaboratorio;
        $user = Auth::user();
        $custom_view = $request->custom_view;
        $orden = OrdenLaboratorio::without(['areas', 'customviews'])->find($idOrden);
        $idexamen = $request->idexamen;
        $items =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['IdExamen', $idexamen]])
            ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])
            ->get();

        $items = $items->groupBy('areaLaboratorio.Nombre', true);


        $cantSinPlantilla = count($items);
        $usuarioGenera = $user->FullName;
        $pdf = new MPDFClass();
        $watermark = $user->generateWatermark();
        $pdf->getMpdf()->SetWatermarkImage($watermark, 0.12, 'P', 'P');
        $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden'));
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|Generado por: ' . $usuarioGenera . '|Pagina{PAGENO} de {nbpg}');
        $p_area = null;
        $num = 0;
        foreach ($items as $akey => $area) {
            foreach ($area as $plkey => $plantilla) {
                if ($p_area === $akey) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($p_area === null) {
                    $p_area = $akey;
                } elseif ($p_area != $akey) {
                    $p_area = $akey;
                }
                if ($cantSinPlantilla === 0 || $plantilla->child) {
                    $pageBreaker = false;
                } elseif (!$plantilla->child) {
                    $pageBreaker = true;
                }
                $pdf->loadView('pdf.laboratorio.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'));
            }
        }
        Auditoria::Registrar($user->IdEmpleado, 'OrdenesLaboratorio', 'Genero_Reporte_Personalizado', $orden->IdOrdenLaboratorio, json_encode($request->all()));
        $pdf->getMpdf()->showWatermarkImage = true;
        $pdf->stream();
    }
    /**
     * Retorna un pdf con los resultados de examenes de una orden de paciente
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function visualizarResultadosPDF(OrdenLaboratorio $orden)
    {
        $idOrden = $orden->IdOrdenLaboratorio;
        $items =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['examen_id', '=', null], ['custom_view', '=', NULL]])
            ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])->get()->groupBy('areaLaboratorio.Nombre');

        $user = $orden->getCompleteUser();
        $pdf = new MPDFClass();
        $pdf->loadHeaderView('pdf.laboratorio.header', compact('orden'));
        $usuarioGenera = needle($user)->FullName;

        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}| COMPLETADO POR: ' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');

        $cantSinPlantilla = count($items);
        $pageBreaker = true;
        if ($cantSinPlantilla > 0) {
            $pdf->loadView('pdf.laboratorio.exportarResultadoPorAreaMPDF', compact('orden', 'items'));
        }
        $items =   Examen::where([['IdOrdenLaboratorio', $idOrden], ['examen_id', '=', null], ['custom_view', '!=', NULL]])
            ->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])->get()->groupBy('areaLaboratorio.Nombre', true);

        $p_area = null;
        $num = 0;
        foreach ($items as $akey => $area) {
            foreach ($area as $plkey => $plantilla) {
                if ($p_area === $akey) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($p_area === null) {
                    $p_area = $akey;
                } elseif ($p_area != $akey) {
                    $p_area = $akey;
                }
                if ($cantSinPlantilla === 0 || $plantilla->child) {
                    $pageBreaker = false;
                } elseif (!$plantilla->child) {
                    $pageBreaker = true;
                }
                $pdf->addView('pdf.laboratorio.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'), [], $pageBreaker);
            }
        }

        $pdf_path = $orden->DescripcionProcedencia . ' -  ' . $orden->ApellidosNombres;
        if ($user == NULL) {
            return $pdf->stream($pdf_path . ' - ' . date('Y-m-d', strtotime($orden->FechaCreacion)) . "- N° " . $orden->IdOrdenLaboratorio . '.pdf');
        } else {
            return $pdf->stream($pdf_path . ' - ' . date('Y-m-d', strtotime($user->FechaCreacion)) . "- N° " . $orden->IdOrdenLaboratorio . '.pdf');
        }
    }

    /**
     * Retorna una vista de como se imprimira una orden
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\View
     */
    public function prueba(OrdenLaboratorio $orden)
    {
        $orden->load('examenes.pruebas');
        return view('pdf.laboratorio.visualizarResultado', compact('orden'));
    }

    /**
     * Retorna un excel con los resultados de ordenes
     * @param \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function ExportEXCEL(Request $request)
    {
        setlocale(LC_ALL, 'es_ES');
        $idArea = $request->idArea;
        $dt = new Carbon($request->fecha . "-01");
        $day = $dt->day;
        $month = $dt->month;
        $year = $dt->year;
        $raw = DB::select("EXEC ProduccionLaboratorioPorIdAreaYFecha ?, ?", [$idArea,  "$year-$month-$day"]);
        $data = collect($raw);
        $area = AreaLaboratorio::find($idArea);
        $nombreArea = $area->Nombre;
        Auditoria::Registrar(Auth::user()->IdEmpleado, 'AreasLaboratorio', 'Genero_Reporte_Produccion', $area->IdAreaLaboratorio, json_encode($request->all()));
        return Excel::download(new ProduccionLaboratorioExport($data, $nombreArea, $dt), "PRODUCCIÓN-$nombreArea-$year-$month.xlsx");
    }
    //Buscar ordenes de laboratorio
    public function buscar(Request $request)
    {
        $paramBusqueda = $request->parametro;
        $tipoBusqueda = $request->tipo;
        $pagesize = $request->pageSize;
        $estado = $request->estado;
        $area_id = $request->area_id;
        $estadoQuery = "";
        switch ($estado) {
            case 'Ingresado':
                $estadoQuery = " and Estado = 'Ingresado'";
                break;
            case 'Procesando':
                $estadoQuery = " and Estado = 'Procesando'";
                break;
            case 'Completado':
                $estadoQuery = " and Estado = 'Completado'";
                break;
            case 'Incompleto':
                $estadoQuery = " and Estado != 'Completado'";
                break;

            default:
                $estadoQuery = "";
                break;
        }
        $ordenes = "";
        $ordenes = OrdenLaboratorio::whereRaw("upper(" . $tipoBusqueda . ") like upper('%' +'" . $paramBusqueda . "' + '%')" . $estadoQuery)
            ->withCount('customviews')
            ->orderBy('FechaCreacion', 'desc');
        if ($area_id != null) {
            $ordenes->whereHas('areas', function ($q) use ($area_id) {
                $q->where('Examenes.IdAreaLaboratorio', '=', $area_id);
            });
        }
        $ordenes = $ordenes->paginate($pagesize);
        if (!$ordenes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'ordenes' => $ordenes];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran registros', 'ordenes' => $ordenes];
        }
    }
    //Buscar ordenes de laboratorio
    public function buscarPrevias(Request $request)
    {
        $paciente = $request->paciente;
        $idPaciente = (int) $paciente['IdPaciente'];
        $NroHistoriaClinica = (int) $paciente['NroHistoriaClinica'];
        $NroDocumento = (int) $paciente['NroDocumento'];
        $ApellidosNombres = $paciente['ApellidosNombres'];

        $condition = " ";
        if ($idPaciente !== 0) {
            $condition = $condition . "IdPaciente = '$idPaciente' or ";
        }
        if ($NroHistoriaClinica !== 0) {
            $condition = $condition . "NroHistoriaClinica = '$NroHistoriaClinica' or ";
        }
        if ($NroDocumento !== 0) {
            $condition = $condition . "NroDocumento = '$NroDocumento' or ";
        }

        $condition = $condition . "ApellidosNombres = '$ApellidosNombres'";

        $resultado = OrdenLaboratorio::whereRaw("OrdenesLaboratorio.FechaCreacion >= DATEADD(day, -1, GETDATE()) AND (" . $condition . ")")
            ->withCount('customviews')
            ->orderBy('FechaCreacion', 'desc')
            ->get();
        return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado ?? []];
    }
    public function delete(Request $request)
    {
        $user = User::find($request->IdEmpleado);
        $id = $request->IdOrdenLaboratorio;
        $orden = OrdenLaboratorio::findOrFail($id);
        try {
            if ($orden->Estado === "Completado" && !$user->canCargo("Respons.Laboratorio")) {
                throw new \Exception("No tienes permisos para eliminar una orden completada");
            }
            $key = 'OL.ExamenesPorIdOL.' . $id;
            $examenes =   Cache::remember($key, 180, function () use ($id) {
                $sinAgrupar = Examen::where('IdOrdenLaboratorio', $id)->with(['pruebas', 'areaLaboratorio', 'empleadoValido' => function ($query) {
                    $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                }])->withCount('pruebas')
                    ->orderBy('pruebas_count', 'asc')
                    ->get();
                $agrupados = $sinAgrupar->groupBy('areaLaboratorio.Nombre');
                return $agrupados;
            });
            $existe_validado = $examenes->reject(function ($group) {
                $state = $group->contains(function ($value, $key) {
                    $dt = new Carbon($value->FechaCreacion);
                    OrdenLaboratorio::eliminarCacheProduccionMensual($value->IdAreaLaboratorio, $dt);
                    return $value->IdEmpleadoValido === NULL;
                });
                return $state;
            })->count() > 0;
            if ($existe_validado && !$user->canCargo("Respons.Laboratorio")) {
                throw new \Exception("No tienes permisos para eliminar ordenes con examenes validados");
            }
            AudDelOrdenLabJob::dispatch($orden, $request->IdEmpleado, $id);
        } catch (\Exception $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        //event(new OrdenEvent((int)$orden->IdOrdenLaboratorio, "Eliminar", $request->IdEmpleado, true, $orden));
        return ['status' => 200, 'message' => 'OK'];
    }
    public function cambiarEstadoImpresion(Request $request)
    {
        try {
            DB::table('OrdenesLaboratorio')
                ->where('IdOrdenLaboratorio', $request->IdOrdenLaboratorio)
                ->update(['EstadoImpresion' => 'Impreso', 'NumeroImpresion' => DB::raw('NumeroImpresion + 1')]);
        } catch (\Throwable $e) {
            return Session::flash('error', $e->getMessage());
        }
        Auditoria::Registrar($request->IdEmpleado, 'OrdenesLaboratorio', 'Actualizar', $request->IdOrdenLaboratorio, 'Actualizo estado de impresion');
        event(new OrdenEvent((int)$request->IdOrdenLaboratorio, "ActualizoImpresion", $request->IdEmpleado, false));
        return ['status' => 200, 'message' => 'OK', 'respuesta' => 'Actualizado'];
    }
    public function editarExamenes(Request $request)
    {
        $orden = OrdenLaboratorio::find($request->IdOrdenLaboratorio);
        $examenes = $orden->examenes->sortBy('child');
        $examenesReg = $examenes->pluck('Descripcion');
        $examenesRegArray = $examenesReg->toArray();
        $examenesNew = $request->examenes;
        $empleado_id = $request->IdEmpleado;
        $examenesAdded = [];
        $examenesRemoved = [];
        DB::beginTransaction();
        try {
            //Agrega nuevos examenes a una orden
            foreach ($examenesNew as $key => $value) {
                //Se esta agregando un nuevo examen a la orden
                if (!in_array($value['Descripcion'], $examenesRegArray)) {
                    array_push($examenesAdded, $value['Descripcion']);
                    $this->clonaExamen($value, $orden->IdOrdenLaboratorio, $request->IdEmpleado);
                };
            }
            //Eliminar examenes de una orden
            $examenesNewArray = [];
            foreach ($examenesNew as $key => $examenNew) {
                array_push($examenesNewArray, $examenNew['Descripcion']);
            }
            foreach ($examenes as $key => $examenReg) {
                $examenRedDes = $examenReg['Descripcion'];
                if (!in_array($examenRedDes, $examenesNewArray)) {
                    if ($examenReg->examen_id === null) {
                        array_push($examenesRemoved, $examenRedDes);
                        if ($examenReg->child) {
                            AudDelExamJob::dispatch($examenReg->toArray(), $examenReg->IdExamen, $empleado_id);
                            DB::delete("delete from Pruebas where IdExamen = '$examenReg->IdExamen'");
                            DB::delete("delete from Examenes WHERE IdExamen = '$examenReg->IdExamen'");
                        } else {
                            $subExamenes = $examenReg->subexamenes;
                            AudDelExamJob::dispatch($examenReg->toArray(), $examenReg->IdExamen, $empleado_id);
                            foreach ($subExamenes as $key => $subexamen) {
                                DB::delete("delete from Pruebas where IdExamen = '$subexamen->IdExamen'");
                            }

                            DB::delete("delete from Examenes WHERE child = '1' and examen_id = '$examenReg->IdExamen'");
                            DB::delete("delete from Examenes WHERE child = '0' and IdExamen = '$examenReg->IdExamen'");
                        }
                    }
                }
            }
            $this->verificarEstado($request->IdOrdenLaboratorio, $request->IdEmpleado);
            $orden->insertInInterfazado();
            Auditoria::Registrar($request->IdEmpleado, 'OrdenesLaboratorio', 'EditarExamenes', $orden->IdOrdenLaboratorio);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw new Exception($th->getMessage(), 1);
        }
        $message = ['added' => $examenesAdded, 'removed' => $examenesRemoved];
        Cache::forget('OL.ExamenesPorIdOL.' . $request->IdOrdenLaboratorio);
        event(new OrdenEvent((int)$request->IdOrdenLaboratorio, "EditarExamenes", $request->IdEmpleado, true, $message));
        return ['status' => 200, 'message' => 'Items sincronizados'];
    }
    public function verificarEstado(Int $IdOrdenLaboratorio, Int $IdEmpleado)
    {
        $examenes = DB::table('Examenes')->where('IdOrdenLaboratorio', $IdOrdenLaboratorio)->get();
        $estado = "Completado";
        foreach ($examenes as $key => $examen) {
            if ($examen->IdEmpleadoValido === NULL && $examen->child) {
                $estado = "Procesando";
            }
        }
        DB::table('OrdenesLaboratorio')
            ->where('IdOrdenLaboratorio', $IdOrdenLaboratorio)
            ->update(['Estado' => $estado]);
        if ($estado === "Completado") {
            event(new OrdenEvent((int)$IdOrdenLaboratorio, "Completo", (int)$IdEmpleado));
        }
    }
    public  function clonaExamen($examen_old, $IdOrdenLaboratorio, $IdEmpleado, $NroExamen = 1)
    {
        if ($examen_old['child']) {
            $this->clonarExamenSinHijos($examen_old, $IdOrdenLaboratorio, $IdEmpleado, null, $NroExamen);
        } else {
            $this->clonarExamenConHijos($examen_old, $IdOrdenLaboratorio, $IdEmpleado, $NroExamen);
        }
    }
    private function clonarExamenConHijos($examen_old, $IdOrdenLaboratorio, $IdEmpleado, $NroExamen = 1)
    {
        $examen = Examen::create([
            'IdOrdenLaboratorio' => $IdOrdenLaboratorio,
            'IdAreaLaboratorio'  => $examen_old['IdAreaLaboratorio'],
            'Descripcion'        => $examen_old['Descripcion'],
            'child'              => $examen_old['child'],
            'prioridad'          => $examen_old['prioridad'],
            'custom_view'        => $examen_old['custom_view'],
            'clave_e'            => $examen_old['IdExamenPlantilla'],
            'empleado_id'        => $IdEmpleado,
            'NroExamen'          => $NroExamen
        ]);
        $plantilla = ExamenPlantilla::find($examen_old['IdExamenPlantilla']);
        $subexamenes = $plantilla->subexamenes;
        foreach ($subexamenes as $key => $examen_old) {
            $this->clonarExamenSinHijos($examen_old, $IdOrdenLaboratorio, $IdEmpleado, $examen->IdExamen);
        }
        $detalle_json = json_encode(['clave_e' => $examen->clave_e, 'IdOrdenLaboratorio' => (string) $IdOrdenLaboratorio]);
        Auditoria::Registrar($IdEmpleado, 'Examenes', 'Registrar', $examen->IdExamen, $detalle_json);
    }
    private function clonarExamenSinHijos($examen_old, $IdOrdenLaboratorio, $IdEmpleado, $Id_padre = NULL, $NroExamen = 1)
    {
        $examen = Examen::create([
            'IdOrdenLaboratorio' => $IdOrdenLaboratorio,
            'IdAreaLaboratorio'  => $examen_old['IdAreaLaboratorio'],
            'Descripcion'        => $examen_old['Descripcion'],
            'child'        => $examen_old['child'],
            'prioridad'        => $examen_old['prioridad'],
            'custom_view'        => $examen_old['custom_view'],
            'clave_e'        => $examen_old['IdExamenPlantilla'],
            'examen_id'        => $Id_padre,
            'empleado_id'        => $IdEmpleado,
            'NroExamen'          => $NroExamen
        ]);
        $plantilla = ExamenPlantilla::find($examen_old['IdExamenPlantilla']);
        $pruebas = $plantilla->pruebas;
        foreach ($pruebas as $key => $prueba_old) {
            $prueba = $prueba_old->replicate()->fill([
                'IdExamen' => $examen->IdExamen
            ]);
            $prueba->IdExamen = $examen->IdExamen;
            $prueba->clave_p = $prueba_old->IdPrueba;
            $prueba->EsPlantilla = false;
            $prueba->Resultado = null;
            $prueba->val_ref_det = null;
            $prueba->ClaveInterfazado = null;
            $prueba->save();
        }
        $detalle_json = json_encode(['clave_e' => $examen->clave_e, 'IdOrdenLaboratorio' =>  (string) $IdOrdenLaboratorio]);
        Auditoria::Registrar($IdEmpleado, 'Examenes', 'Registrar', $examen->IdExamen, $detalle_json);
    }

    private function saveExamen($value, Examen $examen, $idEmpleado)
    {
        $examen->Comentarios = $value['Comentarios'];
        $examen->FechaTomaPrueba = $value['FechaTomaPrueba'];
        $examen->HoraTomaPrueba = $value['HoraTomaPrueba'];
        $examen->TipoMuestra = $value['TipoMuestra'];
        $examen->save();

        $dt = new Carbon($examen->FechaCreacion);
        OrdenLaboratorio::eliminarCacheProduccionMensual($examen->IdAreaLaboratorio, $dt);
        $pruebas = $value['pruebas'];
        $ingreso_resul_count = 0;
        $edito_resul_count = 0;
        $corrigio_resul_val_count = 0;
        foreach ($pruebas as $key => $prueba) {
            $resultado = $prueba['Resultado'];
            if (strlen($resultado) === 0) {
                $resultado = NULL;
            }
            $temp_prueba = Prueba::find($prueba['IdPrueba']);
            if ($resultado !== NULL) {
                if ($temp_prueba->Resultado === NULL) {
                    $ingreso_resul_count += 1;
                    Auditoria::Registrar($idEmpleado, 'Pruebas', 'Resultado', $prueba['IdPrueba'], $resultado);
                } else if ($temp_prueba->Resultado != $resultado) {
                    $acccion = 'Editar';
                    $edito_resul_count += 1;
                    if ($examen->IdEmpleadoValido !== NULL) {
                        $edito_resul_count -= 1;
                        $corrigio_resul_val_count += 1;
                        $acccion = 'Corregir';
                    }
                    Auditoria::Registrar($idEmpleado, 'Pruebas', $acccion, $prueba['IdPrueba'], $resultado);
                }
                $temp_prueba->Resultado = $resultado;
                $temp_prueba->Metodo = $prueba['Metodo'];
                $temp_prueba->adicional = $prueba['adicional'];
                $temp_prueba->save();
            }
        }


        $detalle_json = json_encode(['clave_e' => $examen->clave_e, 'IdOrdenLaboratorio' => (string) $examen->IdOrdenLaboratorio]);
        if ($ingreso_resul_count > 0) {
            Auditoria::Registrar($idEmpleado, 'Examenes', 'INGRESO RESUL.', $examen->IdExamen, $detalle_json);
        }
        if ($edito_resul_count > 0) {
            Auditoria::Registrar($idEmpleado, 'Examenes', 'EDITO RESUL.', $examen->IdExamen, $detalle_json);
        }
        if ($corrigio_resul_val_count > 0) {
            Auditoria::Registrar($idEmpleado, 'Examenes', 'EDITO RESUL. VAL.', $examen->IdExamen, $detalle_json);
        }
        // Auditoria::Registrar($idEmpleado, 'OrdenesLaboratorio', 'Resultado', $examen->IdOrdenLaboratorio);
    }
}
