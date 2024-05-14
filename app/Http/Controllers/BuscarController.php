<?php

namespace App\Http\Controllers;

use App\Classes\RENIEC;
use App\Http\Requests\ConsultaFiliacionSisRequest;
use App\Http\Resources\Buscar\DiagnosticosResource;
use App\Http\Resources\BuscarEmpleadoMedicoResource;
use App\Http\Resources\BuscarEstablecimientoResource;
use App\Http\Resources\BuscarPacienteResource;
use App\Http\Resources\BuscarUbigeoResource;
use App\Http\Resources\ConsultaFiliacionSisResource;
use App\Http\Resources\PacienteNNResource;
use App\Services\ConsultaSis;
use App\Services\ConsultaSis2;
use App\Services\Identidad;
use App\Services\Reniec as ServicesReniec;
use App\Services\SISFiliacionService;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\SIGH\Models\Facturacion\CatalogoPaquete;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Farmacia\Saldo;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use sghPuntosCargaBasicos;


class BuscarController extends Controller
{
    public function personaReniec(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'NroDocumento' => 'required|digits:8',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $result = RENIEC::searchDNI($request->NroDocumento);

        $data = count((array)$result)? $result: null;

        // dd($data);

        return response()->json([
            'status' => $data!=null,
            'data' => $data,
        ]);
    }

    public function searchPersona(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // consulta en base de datos local
        $paciente = Paciente::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])->first();

        $paciente && $paciente->append(['Edad', 'IdTipoEdad']);

        if($paciente==null && $request->IdDocIdentidad==1) { //SOLO DNI
            //consulta en otros servicios por numero de dni
        }

        return response()->json(['data' => $paciente]);
    }

    public function buscarIdentidad(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Identidad::buscar($request->IdDocIdentidad, $request->NroDocumento);

        return response()->json(['data' => $data]);
    }

    public function searchUbigeo(Request $request)
    {
        $search = trim($request->search);

        $data = [];

        if($search!=""){
            $data = Distrito::with(['provincia.departamento'])->where('Nombre', 'like', "$search%")->get();
        }

        return BuscarUbigeoResource::collection($data);
    }

    public function searchPaciente(Request $request)
    {
        $rules['tipo_busqueda'] = 'required';

        if( $request->tipo_busqueda == 'nombres_apellidos'){
            $rules['apellido_paterno'] = 'required_without_all:apellido_materno,primer_nombre,segundo_nombre';
            $rules['apellido_materno'] = 'required_without_all:apellido_paterno,primer_nombre,segundo_nombre';
            $rules['primer_nombre'] = 'required_without_all:apellido_materno,apellido_paterno,segundo_nombre';
            $rules['segundo_nombre'] = 'required_without_all:apellido_materno,primer_nombre,apellido_paterno';
        }else if( $request->tipo_busqueda == 'sis'){
            // $rules['afiliacion_codigo'] = 'required';
            $rules['afiliacion_tipo'] = 'required';
            $rules['afiliacion_formato'] = 'required';
            $rules['afiliacion_contrato'] = 'required';
            // $rules['afiliacion_correlativo'] = 'required';
        }else {
            $rules['numero_dni'] = 'required_if:tipo_busqueda,dni';
            $rules['numero_historia'] = 'required_if:tipo_busqueda,historia';
        }

        $request->validate($rules);


        $result = [];

        if($request->tipo_busqueda=='dni'){
            $result = Paciente::where([
                'IdDocIdentidad' => 1,
                'NroDocumento' => $request->numero_dni,
            ])->get();
        }

        if($request->tipo_busqueda=='historia'){
            $result = Paciente::whereIn('IdTipoNumeracion', [1,2,3])
                ->where('NroHistoriaClinica', $request->numero_historia)->get();
        }

        if($request->tipo_busqueda=='nombres_apellidos'){
            // $result = Procedure::PacientesFiltrarTodosSoloHistoriasDefinit_rap(...$params);

            $query = Paciente::whereHas('HistoriaClinica', function($query){
                        return $query->where('IdEstadoHistoria', 1);
                    })
                    ->whereIn('IdTipoNumeracion', [1, 2, 3] );

            if($request->numero_historia) $query->where('NroHistoriaClinica', $request->numero_historia);
            if($request->numero_dni) $query->where('NroDocumento', $request->numero_dni)->where('IdDocIdentidad', 1);
            if($request->apellido_paterno) $query->where('ApellidoPaterno', 'like', "%$request->apellido_paterno%");
            if($request->apellido_materno) $query->where('ApellidoMaterno', 'like', "%$request->apellido_materno%");
            if($request->primer_nombre) $query->where('PrimerNombre', 'like', "%$request->primer_nombre%");
            if($request->segundo_nombre) $query->where('SegundoNombre', 'like', "%$request->segundo_nombre%");

            $query->orderBy('ApellidoPaterno');
            $query->orderBy('ApellidoMaterno');
            $query->orderBy('PrimerNombre');
            $query->orderBy('SegundoNombre');
            $result = $query->limit(10)->get();
        }

        if($request->tipo_busqueda=='sis'){
            try {
                // dd([
                //     $request->afiliacion_codigo,    //ejm: 160
                //     $request->afiliacion_tipo,      //ejm: 7
                //     $request->afiliacion_formato,   //ejm: 2
                //     $request->afiliacion_contrato,  //ejm: <dni>
                //     $request->afiliacion_correlativo
                // ]);

                $asegurado = SisFiliacion::buscarAsegurados(
                    $request->afiliacion_codigo,    //ejm: 160
                    $request->afiliacion_tipo,      //ejm: 7
                    $request->afiliacion_formato,   //ejm: 2
                    $request->afiliacion_contrato,  //ejm: <dni>
                    $request->afiliacion_correlativo
                );

                SisFiliacion::registrarActualizarAsegurado($asegurado);

                if($asegurado){
                    $result = [ $this->formatAsegurado($asegurado)];
                }

            } catch (Exception $e) {
                $result = [];
            }
        }

        if($request->tipo_busqueda=='sis_dni'){
            // try {
            //     if ($asegurado = SisFiliacion::buscarAseguradosDocIdent($docType, $nroDoc)) {
            //         $rpta = ['status' => 200, 'message' => 'OK', 'asegurado' => $asegurado];
            //         return $rpta;
            //     } else {
            //         return ['status' => 200, 'message' => 'Asegurado no encontrado en SIS'];
            //     }
            // } catch (Exception $e) {
            //     return ['status' => 500, 'message' => $e->getMessage()];
            // }


            // try {
            //     if ($asegurado = SisFiliacion::buscarAsegurados($disa, $codTabla, $tipoFormato, $nroContrato, $correlativo)) {
            //         $oAsegurado = $this->registrarActualizarAsegurado($asegurado);
            //         return response()->json(['status' => 200, 'message' => 'OK', 'asegurado' => $oAsegurado]);

            //     } else {
            //         return ['status' => 200, 'message' => 'Búsqueda no ha arrojado resultados'];
            //     }
            // } catch (Exception $e) {
            //     return ['status' => 500, 'message' => $e->getMessage()];
            // }

        }

        return response()->json(['data' => $result]);
    }

    private function formatAsegurado($asegurado)
    {
        $oAsegurado = SisFiliacion::find($asegurado[0]) ?? new SisFiliacion();

        $item = (object) [];
        $item->IdSiasis = $asegurado[0];
        $item->Codigo = $asegurado[1];
        $item->AfiliacionDisa = $asegurado[2];
        $item->AfiliacionTipoFormato = $asegurado[3];
        $item->AfiliacionNroFormato = $asegurado[4];
        $item->AfiliacionNroIntegrante = strlen($asegurado[5]) == 0 ? null : $asegurado[5];
        $item->IdDocIdentidad = $asegurado[6];
        $item->CodigoEstablAdscripcion = $asegurado[7];
        $item->AfiliacionFecha = $asegurado[8];
        $item->ApellidoPaterno = $asegurado[9];
        $item->ApellidoMaterno = $asegurado[10];
        $item->PrimerNombre = $asegurado[11];
        $item->SegundoNombre = $asegurado[12];
        $item->IdTipoSexo = $asegurado[13]==1? "1": "2";
        $item->FechaNacimiento = $asegurado[14];
        $item->IdDistritoDomicilio = $asegurado[15];
        $item->Estado = $asegurado[16];
        $item->Fbaja = $asegurado[17];
        $item->NroDocumento = ($oAsegurado->DocumentoTipo == "1") ? (strlen($asegurado[18]) > 0 ? $asegurado[18] : $oAsegurado->AfiliacionNroFormato) : null;
        return (array) $item;
    }

    public function searchServicios(Request $request)
    {
        // $data = Procedure::ServiciosFiltrar($lcFiltro);

        $query = DB::connection('sigh')->table('Servicios')
        ->leftJoin('Especialidades', 'Servicios.IdEspecialidad', 'Especialidades.IdEspecialidad')
        ->leftJoin('DepartamentosHospital', 'Especialidades.IdDepartamento', 'DepartamentosHospital.IdDepartamento')
        ->select(
            'Servicios.IdServicio',
            'Servicios.Codigo',
            'Servicios.Nombre',
            'Especialidades.Nombre as Especialidad',
            'Especialidades.IdEspecialidad',
            'Servicios.CodigoServicioHIS',
            'Servicios.EsObservacionEmergencia'
        );

        if($request->IdTipoServicio) $query->where('Servicios.IdTipoServicio', $request->IdTipoServicio);
        if($request->Codigo) $query->where('Servicios.Codigo', $request->Codigo);
        if($request->Nombre) $query->where('Servicios.Nombre', 'like', "%$request->Nombre%");

        $data = $query->orderBy('Servicios.Nombre')
        ->orderBy('Especialidades.Nombre')
        ->get();

        return response()->json($data);
    }

    public function searchMedicos(Request $request)
    {
        $query = DB::connection('sigh')->table('Medicos')
        ->leftJoin('Empleados', 'Medicos.IdEmpleado', 'Empleados.IdEmpleado')
        ->leftJoin('MedicosEspecialidad', 'Medicos.IdMedico', 'MedicosEspecialidad.IdMedico')
        ->leftJoin('Especialidades', 'MedicosEspecialidad.IdEspecialidad', 'Especialidades.IdEspecialidad')
        ->select(
            'Medicos.IdMedico',
            'Empleados.CodigoPlanilla',
            'Empleados.ApellidoPaterno',
            'Empleados.ApellidoMaterno',
            'Empleados.Nombres',
            'Especialidades.Nombre as Especialidad',
            'Medicos.Colegiatura',
            'Empleados.esActivo'
        );

        if($request->IdEspecialidad) $query->where('MedicosEspecialidad.IdEspecialidad', $request->IdEspecialidad);
        if($request->CodigoPlanilla) $query->where('Empleados.CodigoPlanilla', 'like', "%$request->CodigoPlanilla%");
        if($request->ApellidoPaterno) $query->where('Empleados.ApellidoPaterno', 'like', "%$request->ApellidoPaterno%");
        if($request->ApellidoMaterno) $query->where('Empleados.ApellidoMaterno', 'like', "%$request->ApellidoMaterno%");
        if($request->Nombres) $query->where('Empleados.Nombres', 'like', "%$request->Nombres%");

        $data = $query->orderBy('Empleados.ApellidoPaterno')
            ->orderBy('Empleados.ApellidoMaterno')
            ->orderBy('Empleados.Nombres')
            ->get();

        return response()->json($data);

        // $lcFiltro = "";
        // $conditions = [];
        // if($request->IdEspecialidad) $conditions[] = "MedicosEspecialidad.IdEspecialidad = $request->IdEspecialidad";
        // if($request->codigo_planilla) $conditions[] = "Empleados.CodigoPlanilla = ''$request->codigo_planilla''";
        // if($request->ap_paterno) $conditions[] = "Empleados.ApellidoPaterno like ''$request->ap_paterno%''";
        // if($request->ap_materno) $conditions[] = "Empleados.ApellidoMaterno like ''$request->ap_materno%''";
        // if($request->nombres) $conditions[] = "Empleados.Nombres like ''%$request->nombres%''";

        // if(count($conditions)){
        //     $lcFiltro .= "' where ". implode(" and ", $conditions);
        //     $lcFiltro .= " order by Empleados.ApellidoPaterno, Empleados.ApellidoMaterno, Empleados.Nombres'";
        // }

        // $data = Procedure::MedicosFiltrar($lcFiltro);
        // return response()->json($data);
    }

    public function searchEstablecimientos(Request $request)
    {
        $itemsPerPage = $request->itemsPerPage?? -1;

        if(!$request->NoMinsa) {
            $query = Establecimiento::with(['distrito.provincia.departamento']);
        }else {
            $query = EstablecimientoNoMinsa::with(['distrito.provincia.departamento']);
        }


        if($request->Codigo) {
            $codigo = str_pad($request->Codigo, 5, '0', STR_PAD_LEFT);
            $query->where('Codigo', $codigo);
        }

        $request->Nombre && $query->where('Nombre', 'like', "%$request->Nombre%");
        $request->IdDistrito && $query->where('IdDistrito', $request->IdDistrito);

        if($request->IdProvincia) {
            $query->whereHas('distrito', function($query) use($request) {
                return $query->where('IdProvincia', $request->IdProvincia);
            });
        }

        if($request->IdDepartamento) {
            $query->whereHas('distrito.provincia', function($query) use($request) {
                return $query->where('IdDepartamento', $request->IdDepartamento);
            });
        }

        // $data = $query->paginate($itemsPerPage);
        $data = $query->paginate($itemsPerPage);
        return BuscarEstablecimientoResource::collection($data);
    }

    public function searchDiagnosticos(Request $request)
    {
        // $diagnosticos = cache()->rememberForever('diagnosticos', function () {
        //     return Diagnostico::all();
        // });

        // $data = $diagnosticos->filter(function($diagnostico) use($request) {
        //     if($request->searchBy == 'Codigo') {
        //         return \Str::contains($diagnostico->CodigoCIE10, $request->searchText);
        //     }else if($request->searchBy == 'Descripcion') {
        //         return \Str::contains($diagnostico->Descripcion, $request->searchText);
        //     }
        // })->map(function($diagnostico) {
        //     return [
        //         'IdDiagnostico' => $diagnostico->IdDiagnostico,
        //         'Descripcion' => $diagnostico->Descripcion,
        //         'Codigo' => $diagnostico->CodigoCIE10,
        //     ];
        // })->values()->toArray();



        $query = Diagnostico::where('EsActivo', 1)
        ->whereNotNull('DescripcionMINSA');

        $query->when($request->searchBy, function($query) use($request) {
            if($request->searchBy == 'Codigo') {
                $query->where('CodigoCIE10', 'like', "%$request->searchText%");
            }else if($request->searchBy == 'Descripcion') {
                // dd($request->searchText);
                // $query->where('Descripcion', 'like', "%$request->searchText%");
                $search = trim($request->searchText);
                return $query->where(function($q) use($search){
                    return $q->where('Descripcion', 'like', "%{$search}%")
                        ->orWhere('CodigoCIE10', 'like', "{$search}%")
                        ;
                });
            }
        });

        $data = $query->orderBy('Descripcion')
        ->orderBy('CodigoCIE10')
        ->select(
            'IdDiagnostico',
            'Descripcion',
            'CodigoCIE10',
        )
        ->get();

        $data = $data->map(function($diagnostico) {
            return [
                'IdDiagnostico' => $diagnostico->IdDiagnostico,
                'Descripcion' => $diagnostico->Descripcion,
                'Codigo' => $diagnostico->Codigo,
            ];
        });

        return response()->json($data);
    }

    public function buscarDx(Request $request)
    {
        $query = Diagnostico::where('EsActivo', true)
        ->whereNotNull('DescripcionMINSA');

        $query->when($request->searchBy, function($query) use($request) {
            if($request->searchBy == 'Codigo') {
                $query->where('CodigoCIE10', 'like', "%$request->searchText%");
            }else if($request->searchBy == 'Descripcion') {
                $query->where('Descripcion', 'like', "%$request->searchText%");
            }
        });

        $data = $query->orderBy('Descripcion')
        ->orderBy('CodigoCIE10')
        ->select(
            'IdDiagnostico',
            'Descripcion',
            'CodigoCIE10',
        )
        ->paginate(10);

        return DiagnosticosResource::collection($data);
    }

    public function searchDiagnosticosOld(Request $request)
    {
        $query = Diagnostico::where('EsActivo', 1)
        ->whereNotNull('DescripcionMINSA');

        if($request->Codigo) $query->where('CodigoCIE10', 'like', "%$request->Codigo%");
        if($request->Descripcion) $query->where('Descripcion', 'like', "%$request->Descripcion%");

        $itemsPerPage = $request->itemsPerPage?? -1;


        $data = $query->orderBy('Descripcion')
        ->orderBy('CodigoCIE2004')
        ->select(
            'IdDiagnostico',
            'CodigoCIE2004',
            'Descripcion',
            'CodigoCIE10',
            'CodigoCIE9',
            'EsActivo',
            'FechaInicioVigencia'
        )
        ->paginate($itemsPerPage);

        return response()->json($data);
    }

    public function searchCamasDisponibles(Request $request)
    {
        // $data = Procedure::CamasSeleccionarDisponibilidadPorServicioUbicacionActual($request->servicio_id);
        // select
        //     IdCama,
        //     Codigo,
        //     EstadosCama.Descripcion as Estado,
        //     Pacientes.ApellidoPaterno,
        //     Pacientes.ApellidoMaterno,
        //     Pacientes.PrimerNombre,
        //     Pacientes.SegundoNombre,
        //     Pacientes.NroHistoriaClinica
        // from Camas
        //     left join EstadosCama on Camas.IdEstadoCama = EstadosCama.IdEstadoCama
        //     left join Pacientes on Camas.IdPaciente = Pacientes.IdPaciente
        // where
        //     IdServicioPropietario  = @IdServicio


        $query = DB::connection('sigh')->table('Camas')
        ->leftJoin('EstadosCama', 'Camas.IdEstadoCama', 'EstadosCama.IdEstadoCama')
        ->leftJoin('Pacientes', 'Camas.IdPaciente', 'Pacientes.IdPaciente')
        ->select(
            'Camas.IdCama',
            'Camas.Codigo',
            'Camas.IdEstadoCama',
            'EstadosCama.Descripcion as EstadoDescripcion',
            'Pacientes.ApellidoPaterno',
            'Pacientes.ApellidoMaterno',
            'Pacientes.PrimerNombre',
            'Pacientes.SegundoNombre',
            'Pacientes.NroHistoriaClinica',
        );

        if($request->IdServicio) $query->where('IdServicioPropietario', $request->IdServicio);

        $data = $query->get();

        return response()->json($data);
    }

    public function searchProcedimientosPreciosSIS(Request $request)
    {
        // $data = DB::connection('sigh')->select('exec CatalogoServiciosSeleccionarSoloConPreciosEnSIS');
        // $data = collect($data)->unique('IdProducto')->values();

        $data = CatalogoServicio::where('esCPT', 1)
        ->whereHas('precios', function($query){
            return $query->where('IdTipoFinanciamiento', 2)
                ->where(function($query){
                    return $query->where('PrecioUnitario', '>', 0)
                        ->orWhere('SeUsaSinPrecio', true);
                });
        })
        ->with(['precios' => function($query){
            return $query->where('IdTipoFinanciamiento', 2)
                ->where(function($query){
                    return $query->where('PrecioUnitario', '>', 0)
                        ->orWhere('SeUsaSinPrecio', true);
                });
        }])
        ->orderBy('Nombre')
        ->get();
        return response()->json(['data' => $data]);
    }

    public function searchMedicamentos(Request $request)
    {
        $IdFarmacia = $request->IdFarmacia;

        if($IdFarmacia==-1){ //TODOS LOS ITEMS
            // $data = Procedure::CatalogoBienesInsumosResumenSeleccionarPorFiltro('', ' ORDER BY Nombre');
            $query = CatalogoBienInsumo::query();

            $request->Medicamento && $query->where('Nombre', 'like', "%$request->Medicamento%");

            $data = $query->orderBy('Nombre')
                ->select([
                    'IdProducto',
                    'Codigo',
                    'Nombre'
                ])
                ->paginate(10);
        }else { // SOLO ITEMS CON SALDO
            // exec farmSaldoTotalesSoloMayoresAcero
            $query = CatalogoBienInsumo::query();
            $request->Medicamento && $query->where('Nombre', 'like', "%$request->Medicamento%");

            $query->whereHas('saldos', function($query) use($IdFarmacia){
                $query->where('cantidad', '>', 0)->whereHas('almacen', function($q) use($IdFarmacia) {
                    $q->where('idTipoLocales', 'F');
                    $IdFarmacia && $q->where('idAlmacen', $IdFarmacia);
                    return $q;
                });
            });

            $data = $query->orderBy('Nombre')
            ->select([
                'IdProducto',
                'Codigo',
                'Nombre',
            ])
            ->paginate(10);

            // $query = DB::connection('sigh')->table('farmSaldo')
            //     ->leftJoin('farmAlmacen', 'farmSaldo.idAlmacen', 'farmAlmacen.idAlmacen')
            //     ->leftJoin('FactCatalogoBienesInsumos', 'farmSaldo.idProducto', 'FactCatalogoBienesInsumos.IdProducto')
            //     ->where('farmSaldo.cantidad', '>', 0)
            //     ->where('farmAlmacen.idTipoLocales', 'F');

            // $IdFarmacia && $query->where('farmAlmacen.idAlmacen', $IdFarmacia);
            // $request->Medicamento && $query->where('FactCatalogoBienesInsumos.Nombre', 'like', "%$request->Medicamento%");
            // $data = $query->orderBy('FactCatalogoBienesInsumos.Nombre')
            //     ->select([
            //         'FactCatalogoBienesInsumos.IdProducto',
            //         'FactCatalogoBienesInsumos.Codigo',
            //         'FactCatalogoBienesInsumos.Nombre',
            //     ])
            //     ->distinct()
            //     ->paginate(10);
        }
        return response()->json(['items' => $data]);
    }

    public function searchMedicamentosPrecios(Request $request)
    {
        $request->validate([
            'IdTipoFinanciamiento' => 'required',
            'IdItems' => 'required|min:1|array',
            'IdPuntoCarga' => 'required',
        ]);

        if($request->IdPuntoCarga == sghPuntosCargaBasicos::sghPtoCargaFarmacia){
            $items = CatalogoBienInsumoHosp::where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
            ->whereIn('IdProducto', $request->IdItems)
            ->get();
        }else {
            $items = CatalogoServicioHosp::where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
            ->whereIn('IdProducto', $request->IdItems)
            ->get();
        }

        return response()->json(['items' => $items]);
    }

    public function searchMedicamentosSaldos(Request $request)
    {
        $request->validate([
            'IdProductos' => 'required|min:1|array',
        ]);

        $items = DB::connection('sigh')->table('farmAlmacen')
            ->rightJoin('farmSaldo', 'farmAlmacen.idAlmacen', 'farmSaldo.idAlmacen')
            ->where([
                'farmAlmacen.idTipoSuministro' => '01',
                'farmAlmacen.idEstado' => 1,
                'farmAlmacen.idTipoLocales' => 'F',
            ])
            ->whereIn('farmSaldo.idProducto', $request->IdProductos)
            ->orderBy('farmAlmacen.idAlmacen')
            ->get();

        return response()->json(['items' => $items]);
    }

    public function searchMedicamentosPreciosSaldosDinamic(Request $request)
    {
        $request->validate([
            'IdTipoFinanciamiento' => 'required',
            'items' => 'required|min:1|array',
            'items.*.IdProducto' => 'required|integer',
            'items.*.IdPuntoCarga' => 'required|integer',
            // 'items.*.IdFarmacia' => 'required|integer',
        ]);

        $items = collect($request->items);
        $IdItemsFarm = $items->where('IdPuntoCarga', PuntoCarga::FARMACIA)->pluck('IdProducto')->toArray();
        $IdItemsServ = $items->where('IdPuntoCarga', '<>', PuntoCarga::FARMACIA)->pluck('IdProducto')->toArray();

        $preciosFarm = collect([]);
        $preciosServ = collect([]);
        $saldosFarm = collect([]);
        // dd($IdItemsFarm, $IdItemsServ);

        if(count($IdItemsFarm)){
            $preciosFarm = CatalogoBienInsumoHosp::query()
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ->whereIn('IdProducto', $IdItemsFarm)
                ->get();
            $saldosFarm = Saldo::whereIn('idProducto', $IdItemsFarm)
                ->whereHas('almacen', function($query) {
                    return $query->where([
                        'farmAlmacen.idTipoSuministro' => '01', // 01:sismed, 02:donaciones
                        'farmAlmacen.idEstado' => 1,
                        'farmAlmacen.idTipoLocales' => 'F',
                    ]);
                })
                ->get();
        }
        if(count($IdItemsServ)){
            $preciosServ = CatalogoServicioHosp::query()
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ->whereIn('IdProducto', $IdItemsServ)
                ->get();
        }

        // dd([
        //     'preciosFarm' => $preciosFarm->count(),
        //     'saldosFarm' => $saldosFarm->count(),
        //     'preciosServ' => $preciosServ->count(),
        // ]);

        foreach($items as $key => $item)
        {
            if($item['IdPuntoCarga'] == PuntoCarga::FARMACIA){ // farmacia
                $precio = $preciosFarm->firstWhere('IdProducto', $item['IdProducto']);
                $saldos = $saldosFarm->where('idProducto', $item['IdProducto']);
                $item['Precio'] = $precio? $precio->PrecioUnitario: 0;

                if($request->IdFarmacia) {
                    $saldos = $saldos->where('idAlmacen', $request->IdFarmacia);
                }

                $item['SaldoActual'] = $saldos->sum('cantidad');
                $item['Hay'] = $item['SaldoActual'] > 0;
            }else { //servicio
                $precio = $preciosServ->firstWhere('IdProducto', $item['IdProducto']);
                $item['Precio'] = $precio? $precio->PrecioUnitario: 0;
                $item['Hay'] = $item['Precio'] > 0;
                $item['SaldoActual'] = 0;
            }
            $items[$key] = $item;
        }

        return response()->json(['data' => $items]);
    }

    public function consultaReniec(Request $request){
        $validator = Validator::make($request->all(), [
            'NroDocumento' => 'required|digits_between:8,12',
            'TipoDocumento' => 'required',
        ]);

        if($validator->fails()) return response()->json($validator->errors(), 422);

        if($request->TipoDocumento == 1) { //consulta reniec
            $result = ServicesReniec::consulta($request->NroDocumento);
            if($result['success'] == true){
                $data = $result['data'];
                $data = [
                    'IdTipoDocumento' => (int) $request->TipoDocumento,
                    'numero_dni' => $data['numero_dni'],
                    'apellido_paterno' => $data['apellido_paterno'],
                    'apellido_materno' => $data['apellido_materno'],
                    'nombres' => $data['nombres'],
                    'sexo' => $data['sexo'],
                    'estado_civil' => $data['estado_civil'],
                    'fecha_naci' => $data['fecha_naci'],
                    'depa_domi' => $data['depa_domi'],
                    'prov_domi' => $data['prov_domi'],
                    'dist_domi' => $data['dist_domi'],
                    'depa_naci' => $data['depa_naci'],
                    'prov_naci' => $data['prov_naci'],
                    'dist_naci' => $data['dist_naci'],
                    'imagen' => $data['imagen'],
                    'direccion' => $data['direccion'],
                    'numero_direccion' => $data['numero_direccion'],
                    'urbanizacion' => $data['urbanizacion'],
                    'etapa' => $data['etapa'],
                    'manzana' => $data['manzana'],
                    'lote' => $data['lote'],
                    'nombre_padre' => $data['nombre_padre'],
                    'nombre_madre' => $data['nombre_madre'],
                    'fecha_expedicion' => $data['fecha_expedicion'],
                    'digito_verificacion' => $data['digito_verificacion']
                ];
                return response()->json([
                    'success' => true,
                    'data' => $data,
                ]);
            }else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ]);
            }
        }else{
            return response()->json([
                'success' => false,
                'message' => 'Servicio de consulta no disponible',
            ]);
        }

        /*if($request->TipoDocumento == 2) {
            return response()->json([
                'success' => false,
                'message' => 'Servicio de consulta no disponible',
            ]);
        }*/
    }

    public function consultaReniecPdf(Request $request){
        $result = ServicesReniec::consulta($request->NroDocumento);
        //dd($result);
        $data = $result['data'];
        $mpdf = mpdfclass(["margin_top" => 10], false);
        //$img_1 = 'img/logo/hospi.png';
        //$mpdf->loadHeaderView('pdf.common.header_landscape_v2', compact('img_1'));
        $mpdf->loadView('pdf.consulta_reniec.consulta', compact('data'));
        return $mpdf->stream();
        //return view('pdf.consulta_reniec.consulta', compact('data'));
    }


    public function consultaFiliacionSis(ConsultaFiliacionSisRequest $request)
    {
        $success = false;
        $filiacion = null;
        $message = false;

        $consultaSis = new ConsultaSis();

        if($request->TipoBusqueda=='PorDocumento'){
            $res = $consultaSis->consulta(1, $request->TipoDocumento, $request->NroDocumento, null, null, null, null);

            $success = $res['success']?? false;
            $data = $res['data']?? null;
            $message = $res['message']?? null;

            if($success) $filiacion = SisFiliacion::registraActualiza($data);

        }else if($request->TipoBusqueda=='PorIdPaciente'){

            $paciente = Paciente::find($request->IdPaciente);
            $res = $consultaSis->consulta(1, $paciente->IdDocIdentidad, $paciente->NroDocumento, null, null, null, null);

            $success = $res['success']?? false;
            $data = $res['data']?? null;
            $message = $res['message']?? null;
            if($success) $filiacion = SisFiliacion::registraActualiza($data);

        }else {
            $res = $consultaSis->consulta(2, null, null, $request->Disa, $request->TipoFormato, $request->NroContrato, $request->Correlativo);
            $success = $res['success']?? false;
            $data = $res['data']?? null;
            $message = $res['message']?? null;

            if($success) $filiacion = SisFiliacion::registraActualiza($data);
        }

        return response()->json([
            'status' => $success,
            'message' => $message,
            'filiacion' => $success? new ConsultaFiliacionSisResource($filiacion): null,
        ]);
    }

    public function consultaFiliacionSisOld(ConsultaFiliacionSisRequest $request)
    {
        $filiacion = null;
        $success = false;
        $error = false;


        if($request->TipoBusqueda=='PorDocumento'){

            $params = [
                'TipoDocumento' => $request->TipoDocumento,
                'NroDocumento' => $request->NroDocumento,
            ];

            $res = SISFiliacionService::consulta(1, $params);

            $success = $res['success']?? false;
            $data = $res['data']?? null;
            $error = $res['error']?? null;

            if($success){
                $filiacion = SisFiliacion::registraActualiza($data);
            }

        }else if($request->TipoBusqueda=='PorIdPaciente'){
            $paciente = Paciente::find($request->IdPaciente);
            $params = [
                'TipoDocumento' => $paciente->IdDocIdentidad,
                'NroDocumento' => $paciente->NroDocumento,
            ];

            $res = SISFiliacionService::consulta(1, $params);
            $success = $res['success']?? false;
            $data = $res['data']?? null;
            $error = $res['error']?? null;

            if($success){
                $filiacion = SisFiliacion::registraActualiza($data);
            }
        }else {

            $codigoTabla = explode('-', $request->Tabla)[1];

            $res = SISFiliacionService::consulta(2, [
                'Disa' => $request->Disa,
                'TipoFormato' => $request->TipoFormato,
                'NroContrato' => $request->NroContrato,
                'Correlativo' => $request->Correlativo
            ]);

            // $res = ModelsSisFiliacion::buscarAsegurados(
            //     $request->Disa,
            //     $codigoTabla,
            //     $request->TipoFormato,
            //     $request->NroContrato,
            //     null
            // );
            // if($success) {
            //     $filiacion = SisFiliacion::registraActualizaOld($data);
            // }

            $success = $res['success']?? false;
            $data = $res['data']?? null;
            $error = $res['error']?? null;
            if($success){
                $filiacion = SisFiliacion::registraActualiza($data);
            }
        }

        return response()->json([
            'status' => $success,
            'error' => $error,
            'filiacion' => $success? new ConsultaFiliacionSisResource($filiacion): null,
        ]);
    }

    public function buscarCatalogoServicios(Request $request)
    {
        $request->validate([
            'IdPuntoCarga' => 'required',
            // 'IdCuentaAtencion' => 'required'
        ]);

        $IdPuntoCarga = $request->IdPuntoCarga;
        $IdCuentaAtencion = $request->IdCuentaAtencion?? null;
        $IdFuenteFiananciamiento = 0;

        if($IdCuentaAtencion){
            $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuentaAtencion);
            $IdFuenteFiananciamiento = $atencion? $atencion->idFuenteFinanciamiento: 0;
        }

        $data = CatalogoServicio::buscarProcedimientos($IdPuntoCarga, $IdFuenteFiananciamiento);

        return response()->json(['data' => $data]);
    }

    public function buscarCatalogoMedicamentos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdTipoFinanciamiento' => 'required',
            'IdFarmacia' => 'required', //-1, 0, REAL_ID's
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $query = CatalogoBienInsumo::receta($request->IdTipoFinanciamiento, $request->IdFarmacia);

        if($request->Medicamento){
            $query->where('Nombre', 'like', "%$request->Medicamento%");
        }

        $data = $query->orderBy('Nombre')
            ->paginate(10);

        return response()->json($data);
    }

    public function buscarCatalogoPaquetes(Request $request)
    {
        $request->validate([
            'IdPuntoCarga' => 'required',
            // 'IdCuentaAtencion' => 'required'
        ]);

        $IdPuntoCarga = $request->IdPuntoCarga;
        $IdCuentaAtencion = $request->IdCuentaAtencion?? null;
        $IdFarmacia = $request->IdFarmacia?? -1;
        $IdFuenteFiananciamiento = 0;
        $IdTipoFinanciamiento = 2;

        if($IdCuentaAtencion){
            $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuentaAtencion);
            $IdFuenteFiananciamiento = $atencion? $atencion->idFuenteFinanciamiento: 0;
            $IdTipoFinanciamiento = $atencion? $atencion->IdTipoFinanciamiento: 2;
        }

        $paquetes = CatalogoPaquete::with(['detalles' => function($query) use($IdPuntoCarga){
            return $query->where('idPuntoCarga', $IdPuntoCarga);
        }])
        ->where('IdPuntoCarga', $IdPuntoCarga)
        ->when($request->Nombre, function($query) use($request){
            return $query->where('Descripcion', 'like', "%$request->Nombre%");
        })
        // ->get();
        ->paginate(10);

        // Obtener todos los id de los productos usuados
        $ids = collect($paquetes->items())->flatMap->detalles->pluck('idProducto')->unique()->values()->toArray();
        // dd($ids);

        if($IdPuntoCarga != PuntoCarga::FARMACIA){
            $items = CatalogoServicio::buscarProcedimientos($IdPuntoCarga, $IdFuenteFiananciamiento, $ids);
        }else{
            // $items = CatalogoBienInsumo::receta($IdTipoFinanciamiento, $IdFarmacia)
            $items = CatalogoBienInsumo::query()
                // ->whereHas('precios', function($query) use($IdTipoFinanciamiento) {
                //     return $query->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
                // })
                // ->with(['precios' => function($query) use($IdTipoFinanciamiento) {
                //     return $query->where('IdTipoFinanciamiento', $IdTipoFinanciamiento);
                // }])
                ->with(['precios', 'saldosFarm'])
                ->whereIn('IdProducto', $ids)
                ->orderBy('Nombre')
                ->get();
        }

        tap($paquetes)->map(function($paquete) use($items){
            $paquete->items = $paquete->detalles->map(function($detalle) use ($items){
                $item = $items->firstWhere('IdProducto', $detalle->idProducto);
                if(!$item){
                    dd('detalle no encontrado', $item);
                }
                return $item;
            })->toArray();
            // dd($paquete->toArray());
        });


        // foreach($paquetes as $paquete)
        // {
        //     $paquete->items = $paquete->detalles->map(function($detalle) use ($items){
        //         $item = $items->firstWhere('IdProducto', $detalle->idProducto);
        //         if(!$item){
        //             dd('detalle no encontrado', $item);
        //         }
        //         return $item;
        //     })->toArray();
        // }

        return response()->json($paquetes);
    }

    public function buscarPacientes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'SearchBy' => 'required',
            'SearchText' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $data = Paciente::query()
            ->when($request->SearchBy == 'Documento', function($query) use($request){
                return $query->where('NroDocumento', $request->SearchText);
            })
            ->when($request->SearchBy == 'Historia', function($query) use($request){
                return $query->where('NroHistoriaClinica', $request->SearchText);
            })
            ->when($request->SearchBy == 'Apellidos', function($query) use($request){
                $searchText = str_replace(' ', '', $request->SearchText);
                $query->where(DB::raw("CONCAT(REPLACE(ApellidoPaterno, ' ', ''), REPLACE(ApellidoMaterno, ' ', ''))"), 'like', "%$searchText%");
            })
            ->when($request->SearchBy == 'Nombres', function($query) use($request){
                $searchText = str_replace(' ', '', $request->SearchText);
                $query->where(DB::raw("CONCAT(REPLACE(PrimerNombre, ' ', ''), REPLACE(SegundoNombre, ' ', ''), REPLACE(TercerNombre, ' ', ''))"), 'like', "%$searchText%");
            })
            ->select([
                'IdPaciente',
                'NroDocumento',
                'NroHistoriaClinica',
                'ApellidoPaterno',
                'ApellidoMaterno',
                'PrimerNombre',
                'SegundoNombre',
                'TercerNombre',
            ])
            ->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('PrimerNombre')
            ->orderBy('SegundoNombre')
            ->orderBy('TercerNombre')
            ->get();

        return BuscarPacienteResource::collection($data);
    }

    public function buscarMedicos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'SearchBy' => 'required',
            'SearchText' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);



        $searchText = str_replace(' ', '', $request->SearchText);

        $data = Empleado::query()
        ->where(DB::raw("CONCAT(REPLACE(ApellidoPaterno, ' ', ''), REPLACE(ApellidoMaterno, ' ', ''))"), 'like', "%$searchText%")
        ->orWhereHas('medico', function($query) use($searchText){
            return $query->where('Colegiatura', 'like', "%$searchText%");
        })
        ->with(['medico'])
        ->get();

        return BuscarEmpleadoMedicoResource::collection($data);
    }

    public function buscarEmpleado(Request $request){
        $data = [];
        if($request->data){
            $data = Empleado::when($request->data, function($q,$value){
                $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
                })
                ->displaySelect();
        }
        return $data;
  
    }

    public function buscarPacienteNN(Request $request){

        $data = Atencion::where('IdCuentaAtencion',$request->IdCuentaAtencion)->first() ?? [];
        return new PacienteNNResource($data);

    }

    public function buscarPacientePorHc(Request $request){

        $data = Paciente::where('NroHistoriaClinica',$request->NroHistoriaClinica)->first();
        return response()->json($data);
        //return new PacienteNNResource($data);

    }
}
